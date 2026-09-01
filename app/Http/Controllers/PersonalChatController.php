<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\GroupMember;
use App\Models\PersonalMessage;
use App\Models\User;
use App\Services\AuditService;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PersonalChatController extends Controller
{
    protected AuditService $auditService;
    protected NotificationService $notificationService;

    public function __construct(AuditService $auditService, NotificationService $notificationService)
    {
        $this->auditService = $auditService;
        $this->notificationService = $notificationService;
    }

    public function inbox()
    {
        $userId = Auth::id();

        $conversations = Conversation::where('user_one_id', $userId)
            ->orWhere('user_two_id', $userId)
            ->with(['userOne', 'userTwo', 'lastMessage.user'])
            ->orderByDesc('last_message_at')
            ->get()
            ->map(function ($conv) use ($userId) {
                $otherUser = $conv->otherUser($userId);
                return [
                    'id' => $conv->id,
                    'other_user' => [
                        'id' => $otherUser->id,
                        'name' => $otherUser->name,
                        'initial' => $otherUser->initial ?? mb_strtoupper(mb_substr($otherUser->name, 0, 1)),
                    ],
                    'last_message' => $conv->lastMessage ? [
                        'message' => $conv->lastMessage->message,
                        'attachment_name' => $conv->lastMessage->attachment_name,
                        'attachment_type' => $conv->lastMessage->attachment_type,
                        'user_id' => $conv->lastMessage->user_id,
                        'time' => $conv->last_message_at?->diffForHumans(),
                    ] : null,
                    'unread_count' => $conv->unreadCount($userId),
                ];
            });

        return view('personal-chat.inbox', compact('conversations'));
    }

    public function show(int $conversationId)
    {
        $userId = Auth::id();
        $conversation = Conversation::findOrFail($conversationId);

        if ($conversation->user_one_id !== $userId && $conversation->user_two_id !== $userId) {
            abort(403);
        }

        $otherUser = $conversation->otherUser($userId);

        $conversation->messages()
            ->where('user_id', '!=', $userId)
            ->where('is_read', false)
            ->update(['is_read' => true, 'read_at' => now()]);

        return view('personal-chat.show', compact('conversation', 'otherUser', 'userId'));
    }

    public function store(Request $request, int $conversationId)
    {
        $userId = Auth::id();
        $conversation = Conversation::findOrFail($conversationId);

        if ($conversation->user_one_id !== $userId && $conversation->user_two_id !== $userId) {
            abort(403);
        }

        $hasFile = $request->hasFile('attachment');
        $data = $request->validate([
            'message' => 'required_without:attachment|nullable|string|max:2000',
            'attachment' => 'nullable|file|max:5120|mimes:jpg,jpeg,png,gif,webp,pdf,doc,docx,xls,xlsx,txt,csv',
        ]);

        $attachmentPath = null;
        $attachmentType = null;
        $attachmentName = null;

        if ($hasFile) {
            $file = $request->file('attachment');
            $attachmentPath = $file->store('chat-attachments', 'public');
            $attachmentName = $file->getClientOriginalName();
            $mimeType = $file->getMimeType();
            $attachmentType = str_starts_with($mimeType, 'image/') ? 'image' : 'document';
        }

        $message = PersonalMessage::create([
            'conversation_id' => $conversationId,
            'user_id' => $userId,
            'message' => $data['message'] ?? ($attachmentName ?? ''),
            'attachment_path' => $attachmentPath,
            'attachment_type' => $attachmentType,
            'attachment_name' => $attachmentName,
        ]);

        $conversation->update([
            'last_message_id' => $message->id,
            'last_message_at' => $message->created_at,
        ]);

        $otherUserId = $conversation->getOtherUserId($userId);
        $sender = Auth::user();

        $this->notificationService->notifyUser(
            $otherUserId,
            __('messages.new_personal_message_title'),
            __('messages.new_personal_message_body', ['name' => $sender->name]),
            'info',
            'Conversation',
            $conversationId
        );

        $this->auditService->log('personal_message_sent', 'PersonalMessage', $message->id, "Sent personal message in conversation #{$conversationId}");

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => [
                    'id' => $message->id,
                    'message' => $message->message,
                    'attachment_path' => $message->attachment_path ? asset('storage/'.$message->attachment_path) : null,
                    'attachment_type' => $message->attachment_type,
                    'attachment_name' => $message->attachment_name,
                    'time' => $message->created_at->diffForHumans(),
                ],
            ]);
        }

        return redirect()->route('personal-chat.show', $conversationId);
    }

    public function fetch(int $conversationId, Request $request)
    {
        $userId = Auth::id();
        $conversation = Conversation::findOrFail($conversationId);

        if ($conversation->user_one_id !== $userId && $conversation->user_two_id !== $userId) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $afterId = (int) $request->query('after', 0);
        $query = $conversation->messages()->with('user');

        if ($afterId > 0) {
            $query->where('id', '>', $afterId);
        }

        $messages = $query->orderBy('id', 'asc')
            ->limit(50)
            ->get()
            ->map(fn($m) => [
                'id' => $m->id,
                'message' => $m->message,
                'user_id' => $m->user_id,
                'user' => [
                    'id' => $m->user->id,
                    'name' => $m->user->name,
                    'initial' => $m->user->initial ?? mb_strtoupper(mb_substr($m->user->name, 0, 1)),
                ],
                'attachment_path' => $m->attachment_path ? asset('storage/'.$m->attachment_path) : null,
                'attachment_type' => $m->attachment_type,
                'attachment_name' => $m->attachment_name,
                'is_read' => $m->is_read,
                'created_at' => $m->created_at->toISOString(),
            ]);

        return response()->json([
            'messages' => $messages,
            'last_id' => $messages->isNotEmpty() ? $messages->last()['id'] : $afterId,
        ]);
    }

    public function startWith(int $otherUserId)
    {
        $userId = Auth::id();
        if ($otherUserId === $userId) {
            return redirect()->route('personal-chat.inbox');
        }

        $conversation = Conversation::findOrCreateBetween($userId, $otherUserId);

        return redirect()->route('personal-chat.show', $conversation->id);
    }

    public function members(Request $request)
    {
        $userId = Auth::id();
        $groupId = defaultGroupId();

        if (! $groupId) {
            return response()->json(['members' => []]);
        }

        $search = $request->query('search', '');

        $members = GroupMember::where('group_id', $groupId)
            ->where('status', 'active')
            ->where('user_id', '!=', $userId)
            ->with('user')
            ->whereHas('user', function ($q) use ($search) {
                if ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                }
            })
            ->get()
            ->map(function ($member) {
                $user = $member->user;
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'initial' => $user->initial ?? mb_strtoupper(mb_substr($user->name, 0, 1)),
                    'role' => $member->role?->name ?? __('messages.member'),
                ];
            });

        return response()->json(['members' => $members]);
    }
}
