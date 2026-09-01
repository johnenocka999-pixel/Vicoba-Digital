<?php

namespace App\Http\Controllers;

use App\Models\GroupMember;
use App\Models\Notice;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NoticeController extends Controller
{
    public function __construct(
        protected NotificationService $notificationService
    ) {}

    public function index()
    {
        $user = Auth::user();
        $notices = Notice::with('user')
            ->where('group_id', defaultGroupId())
            ->when($user->hasRole('member'), fn ($q) => $q->published())
            ->latest()
            ->paginate(15);

        $publishedCount = Notice::where('group_id', defaultGroupId())->published()->count();
        $draftCount = Notice::where('group_id', defaultGroupId())->whereNull('published_at')->count();

        return view('notices.index', compact('notices', 'publishedCount', 'draftCount'));
    }

    public function create()
    {
        return view('notices.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'priority' => 'required|in:normal,important,urgent',
            'publish' => 'nullable|boolean',
        ]);

        $notice = Notice::create([
            'group_id' => defaultGroupId(),
            'user_id' => Auth::id(),
            'title' => $validated['title'],
            'content' => $validated['content'],
            'priority' => $validated['priority'],
            'published_at' => !empty($validated['publish']) ? now() : null,
        ]);

        if (!empty($validated['publish'])) {
            $members = GroupMember::where('group_id', defaultGroupId())->where('status', 'active')->get();
            foreach ($members as $member) {
                $this->notificationService->notifyUser($member->user_id, __('messages.notif_new_notice'), $notice->title, 'info', 'Notice', $notice->id);
            }
        }

        return redirect()->route('notices.index')->with('success', __('messages.notice_created'));
    }

    public function show(Notice $notice)
    {
        $notice->load('user');
        return view('notices.show', compact('notice'));
    }

    public function edit(Notice $notice)
    {
        return view('notices.edit', compact('notice'));
    }

    public function update(Request $request, Notice $notice)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'priority' => 'required|in:normal,important,urgent',
            'publish' => 'nullable|boolean',
        ]);

        $wasDraft = is_null($notice->published_at);
        $notice->update([
            'title' => $validated['title'],
            'content' => $validated['content'],
            'priority' => $validated['priority'],
            'published_at' => !empty($validated['publish']) ? ($notice->published_at ?? now()) : null,
        ]);

        if ($wasDraft && !empty($validated['publish'])) {
            $members = GroupMember::where('group_id', defaultGroupId())->where('status', 'active')->get();
            foreach ($members as $member) {
                $this->notificationService->notifyUser($member->user_id, __('messages.notif_new_notice'), $notice->title, 'info', 'Notice', $notice->id);
            }
        } elseif (! $wasDraft) {
            $members = GroupMember::where('group_id', defaultGroupId())->where('status', 'active')->get();
            foreach ($members as $member) {
                $this->notificationService->notifyUser($member->user_id, __('messages.notif_notice_updated'), __('messages.notif_notice_updated_msg', ['title' => $notice->title]), 'info', 'Notice', $notice->id);
            }
        }

        return redirect()->route('notices.index')->with('success', __('messages.notice_updated'));
    }

    public function destroy(Notice $notice)
    {
        $noticeTitle = $notice->title;
        $groupId = $notice->group_id;
        $notice->delete();

        $members = GroupMember::where('group_id', $groupId)->where('status', 'active')->get();
        foreach ($members as $member) {
            $this->notificationService->notifyUser($member->user_id, __('messages.notif_notice_removed'), __('messages.notif_notice_removed_msg', ['title' => $noticeTitle]), 'warning');
        }

        return redirect()->route('notices.index')->with('success', __('messages.notice_deleted'));
    }
}
