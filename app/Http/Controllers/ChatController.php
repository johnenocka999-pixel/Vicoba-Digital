<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use App\Models\ChatMessageReaction;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class ChatController extends Controller
{
    public function __construct(
        protected AuditService $auditService
    ) {}

    protected function getGroup()
    {
        return defaultGroup();
    }

    protected function mapMessage(ChatMessage $m, int $userId): array
    {
        return [
            'id' => $m->id,
            'user_name' => $m->user->name,
            'initial' => $m->user->initial,
            'role' => $m->user->roles->first()?->name ?? __('messages.member'),
            'message' => $m->message,
            'time' => $m->created_at->diffForHumans(),
            'is_mine' => $m->user_id === $userId,
            'reply_to' => $m->replyTo ? [
                'id' => $m->replyTo->id,
                'message' => $m->replyTo->message,
                'user_name' => $m->replyTo->user->name,
            ] : null,
            'reactions' => $m->reactions
                ->groupBy('reaction')
                ->map(fn($group) => [
                    'reaction' => $group->first()->reaction,
                    'count' => $group->count(),
                    'reacted' => $group->contains('user_id', $userId),
                ])
                ->values(),
            'attachment_path' => $m->attachment_path ? asset('storage/'.$m->attachment_path) : null,
            'attachment_type' => $m->attachment_type,
            'attachment_name' => $m->attachment_name,
        ];
    }

    public function index()
    {
        $group = $this->getGroup();
        if (! $group) {
            return redirect()->route('dashboard')->with('error', __('messages.no_group'));
        }
        $userId = Auth::id();
        $messages = ChatMessage::with(['user.roles', 'replyTo.user', 'reactions'])
            ->where('group_id', $group->id)
            ->orderBy('created_at', 'desc')
            ->limit(50)
            ->get()
            ->reverse();

        $chatMessages = $messages->map(fn($m) => $this->mapMessage($m, $userId))->values();
        $lastId = $messages->last()?->id ?? 0;

        $members = $group->members()->where('status', 'active')->with(['role', 'user'])->get();
        $totalMembers = $members->count();

        return view('chat.index', compact('group', 'chatMessages', 'lastId', 'members', 'totalMembers'));
    }

    public function store(Request $request)
    {
        $group = $this->getGroup();
        if (! $group) {
            return redirect()->route('dashboard')->with('error', __('messages.no_group'));
        }

        $hasFile = $request->hasFile('attachment');
        $data = $request->validate([
            'message' => 'required_without:attachment|nullable|string|max:2000',
            'reply_to_id' => 'nullable|integer|exists:chat_messages,id',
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

        $message = ChatMessage::create([
            'group_id' => $group->id,
            'user_id' => Auth::id(),
            'reply_to_id' => $data['reply_to_id'] ?? null,
            'message' => $data['message'] ?? ($attachmentName ?? ''),
            'attachment_path' => $attachmentPath,
            'attachment_type' => $attachmentType,
            'attachment_name' => $attachmentName,
        ]);

        $this->auditService->log('chat_message_sent', 'ChatMessage', $message->id, "Sent message in group #{$group->id}");

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message->load(['user.roles', 'replyTo.user', 'reactions']),
            ]);
        }

        return redirect()->route('chat.index');
    }

    public function typing()
    {
        $typing = Cache::get('chat.typing', []);
        $typing[Auth::id()] = time() + 5;
        Cache::put('chat.typing', $typing, 10);

        return response()->json(['success' => true]);
    }

    public function fetch(Request $request)
    {
        $request->validate([
            'after' => 'nullable|integer|min:0',
        ]);

        $group = $this->getGroup();
        if (! $group) {
            return response()->json(['messages' => [], 'last_id' => (int) $request->after]);
        }
        $query = ChatMessage::with(['user.roles', 'replyTo.user', 'reactions'])
            ->where('group_id', $group->id);

        if ($afterId = $request->after) {
            $query->where('id', '>', $afterId);
        }

        $messages = $query->orderBy('created_at', 'asc')->get();

        // Get typing users (active within last 5 seconds, excluding current user)
        $typing = Cache::get('chat.typing', []);
        $typing = array_filter($typing, fn($ts) => $ts > time());
        unset($typing[Auth::id()]);
        $typingUsers = User::whereIn('id', array_keys($typing))->get()->map(fn($u) => [
            'id' => $u->id,
            'name' => $u->name,
            'initial' => $u->initial,
        ])->values();

        return response()->json([
            'messages' => $messages,
            'last_id' => $messages->last()?->id ?? (int) $request->after,
            'typing_users' => $typingUsers,
        ]);
    }

    public function react(Request $request, ChatMessage $message)
    {
        $group = $this->getGroup();
        if (! $group || $message->group_id !== $group->id) {
            return response()->json(['success' => false, 'message' => 'Invalid message'], 403);
        }

        $data = $request->validate([
            'reaction' => 'required|string|max:10',
        ]);

        $userId = Auth::id();

        $existing = ChatMessageReaction::where('chat_message_id', $message->id)
            ->where('user_id', $userId)
            ->where('reaction', $data['reaction'])
            ->first();

        if ($existing) {
            $existing->delete();
            $reacted = false;
        } else {
            ChatMessageReaction::create([
                'chat_message_id' => $message->id,
                'user_id' => $userId,
                'reaction' => $data['reaction'],
            ]);
            $reacted = true;
        }

        $message->load('reactions');

        return response()->json([
            'success' => true,
            'reacted' => $reacted,
            'reactions' => $message->reactions
                ->groupBy('reaction')
                ->map(fn($group) => [
                    'reaction' => $group->first()->reaction,
                    'count' => $group->count(),
                    'reacted' => $group->contains('user_id', $userId),
                ])
                ->values(),
        ]);
    }
}
