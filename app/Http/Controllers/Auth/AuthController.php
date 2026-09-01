<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Group;
use App\Models\GroupMember;
use App\Models\JoinRequest;
use App\Models\Role;
use App\Models\User;
use App\Services\AuditService;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function __construct(
        protected AuditService $auditService,
        protected NotificationService $notificationService
    ) {}

    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);
        $user = User::where('email', $credentials['email'])->first();
        if ($user && ! $user->is_active) {
            return back()->withErrors(['email' => __('messages.error_account_deactivated')])->onlyInput('email');
        }
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $locale = session('locale');
            $request->session()->regenerate();
            if ($locale) {
                session(['locale' => $locale]);
                app()->setLocale($locale);
            }
            $this->auditService->log('LOGIN', 'User', Auth::id(), 'User logged in');

            // Redirect to QR check-in if pending
            if (session('checkin_token')) {
                $token = session('checkin_token');
                session()->forget('checkin_token');
                return redirect()->route('meetings.qr-checkin', $token);
            }

            $membership = GroupMember::where('user_id', Auth::id())
                ->where('group_id', defaultGroupId())
                ->first();

            if ($membership && $membership->status === 'pending') {
                return redirect()->route('membership.pending');
            }

            return redirect($this->redirectBasedOnRole());
        }

        return back()->withErrors(['email' => __('messages.error_invalid_credentials')])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        $this->auditService->log('LOGOUT', 'User', Auth::id(), 'User logged out');
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'phone' => 'nullable|string|min:10|max:15|regex:/^(\+?\d{1,3}[-.\s]?)?\d{9,12}$/',
            'sex' => 'nullable|in:male,female',
            'location' => 'nullable|string|max:255',
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)/',
            ],
        ]);

        $user = DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'sex' => $validated['sex'] ?? null,
                'location' => $validated['location'] ?? null,
                'password' => Hash::make($validated['password']),
            ]);

            $memberRole = Role::where('name', 'member')->first();
            if (! $memberRole) {
                $memberRole = Role::create(['name' => 'member', 'description' => 'Regular group member']);
            }
            $user->roles()->attach($memberRole);

            $group = \App\Models\Group::first();
            if ($group) {
                $group->loadCount('groupMembers');
                if ($group->group_members_count >= $group->max_members) {
                    throw new \RuntimeException('The group has reached its maximum member capacity.');
                }

                $user->groups()->attach($group->id, [
                    'status' => 'pending',
                    'joined_at' => now(),
                ]);

                $registrationFee = $group->registration_fee ?? 100000;

                JoinRequest::create([
                    'user_id' => $user->id,
                    'group_id' => $group->id,
                    'status' => 'pending',
                    'registration_fee' => $registrationFee,
                    'backpay_amount' => 0,
                    'total_amount' => $registrationFee,
                ]);

                $chairpersons = GroupMember::where('group_id', $group->id)
                    ->whereHas('user.roles', fn ($q) => $q->where('name', 'chairperson'))
                    ->get();

                foreach ($chairpersons as $cp) {
                    $this->notificationService->notifyUser(
                        $cp->user_id,
                        __('messages.notif_new_join_request'),
                        __('messages.notif_new_join_request_msg', ['name' => $user->name, 'group' => $group->name]),
                        'info',
                        'JoinRequest',
                        $user->id
                    );
                }

                $this->notificationService->notifyGroup(
                    $group->id,
                    __('messages.notif_new_member_group'),
                    __('messages.notif_new_member_group_msg', ['name' => $user->name]),
                    'info',
                    'JoinRequest',
                    $user->id,
                    null,
                    $user->id
                );
            }

            $this->auditService->log('CREATE', 'User', $user->id, 'User registered');

            return $user;
        });

        return redirect()->route('login')->with('success', __('messages.registration_successful'));
    }

    public function changePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => 'required|current_password',
            'new_password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)/',
            ],
        ]);
        auth()->user()->update(['password' => Hash::make($validated['new_password'])]);
        $this->auditService->log('UPDATE', 'User', Auth::id(), 'User changed password');

        $this->notificationService->notifyUser(
            Auth::id(),
            __('messages.notif_password_changed'),
            __('messages.notif_password_changed_msg'),
            'warning'
        );

        return back()->with('success', __('messages.password_changed'));
    }

    public function updateProfilePhoto(Request $request)
    {
        $validated = $request->validate([
            'profile_photo' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $user = Auth::user();

        if ($user->profile_photo) {
            $oldPath = storage_path('app/public/'.$user->profile_photo);
            if (file_exists($oldPath)) {
                unlink($oldPath);
            }
        }

        $path = $request->file('profile_photo')->store('profile-photos', 'public');
        $user->update(['profile_photo' => $path]);

        $this->auditService->log('UPDATE', 'User', $user->id, 'Profile photo updated');

        $this->notificationService->notifyUser(
            $user->id,
            __('messages.notif_profile_photo_updated'),
            __('messages.notif_profile_photo_updated_msg'),
            'info'
        );

        return back()->with('success', __('messages.profile_photo_updated'));
    }

    protected function redirectBasedOnRole(): string
    {
        $user = Auth::user();
        if ($user->hasRole('chairperson')) {
            return route('chairperson.dashboard');
        }
        if ($user->hasRole('treasurer')) {
            return route('treasurer.dashboard');
        }
        if ($user->hasRole('secretary')) {
            return route('secretary.dashboard');
        }

        return route('member.dashboard');
    }

}
