<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\UserNotificationPreference;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class NotificationController extends Controller
{
    public function __construct(
        protected NotificationService $notificationService
    ) {}

    public function index()
    {
        $notifications = $this->notificationService->getUserNotifications(Auth::id());

        return view('notifications.index', compact('notifications'));
    }

    public function markAsRead(Notification $notification)
    {
        if ($notification->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }
        $this->notificationService->markAsRead($notification->id);

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'count' => $this->notificationService->getUnreadCount(Auth::id()),
            ]);
        }

        return back()->with('success', __('messages.notification_marked_read'));
    }

    public function markAllAsRead()
    {
        $this->notificationService->markAllAsRead(Auth::id());

        if (request()->expectsJson()) {
            return response()->json(['success' => true, 'count' => 0]);
        }

        return back()->with('success', __('messages.notifications_all_read'));
    }

    public function destroy(Notification $notification)
    {
        if ($notification->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }
        $notification->delete();

        return back()->with('success', __('messages.notification_deleted'));
    }

    public function unreadCount()
    {
        $userId = Auth::id();
        $latest = Notification::where('user_id', $userId)->where('status', 'unread')->latest()->first();

        return response()->json([
            'count' => $this->notificationService->getUnreadCount($userId),
            'latest' => $latest ? ['title' => $latest->title, 'type' => $latest->type] : null,
        ]);
    }

    public function dropdown()
    {
        $userId = Auth::id();
        $notifications = Notification::where('user_id', $userId)
            ->latest()
            ->limit(8)
            ->get()
            ->map(fn ($n) => [
                'id' => $n->id,
                'type' => $n->type,
                'title' => $n->title,
                'message' => Str::limit($n->message, 80),
                'status' => $n->status,
                'reference_type' => $n->reference_type,
                'reference_id' => $n->reference_id,
                'created_at' => $n->created_at->diffForHumans(),
            ]);

        return response()->json([
            'count' => $this->notificationService->getUnreadCount($userId),
            'notifications' => $notifications,
        ]);
    }

    public function updatePreferences(Request $request)
    {
        $userId = Auth::id();
        $prefs = $request->input('preferences', []);

        foreach ($prefs as $prefId => $data) {
            $pref = UserNotificationPreference::where('id', $prefId)->where('user_id', $userId)->first();
            if ($pref) {
                $pref->update([
                    'email' => isset($data['email']),
                    'in_app' => isset($data['in_app']),
                ]);
            }
        }

        return back()->with('success', __('messages.preferences_updated'));
    }
}
