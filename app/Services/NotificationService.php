<?php

namespace App\Services;

use App\Enums\NotificationType;
use App\Events\NotificationCreated;
use App\Mail\NotificationMail;
use App\Models\Notification;
use App\Models\User;
use App\Models\UserNotificationPreference;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class NotificationService
{
    public function notifyUser(
        int $userId,
        string $title,
        string $message,
        string|NotificationType $type = 'info',
        ?string $referenceType = null,
        ?int $referenceId = null,
        ?string $category = null
    ): ?Notification {
        $typeValue = $type instanceof NotificationType ? $type->value : $type;
        $prefKey = $category ?? $typeValue;

        if (! UserNotificationPreference::wantsInApp($userId, $prefKey)) {
            return null;
        }
        $notif = Notification::create([
            'user_id' => $userId,
            'type' => $typeValue,
            'title' => $title,
            'message' => $message,
            'status' => 'unread',
            'reference_type' => $referenceType,
            'reference_id' => $referenceId,
        ]);
        try {
            event(new NotificationCreated($notif));
        } catch (\Throwable $e) {
            Log::debug("Broadcast event skipped: {$e->getMessage()}");
        }
        if (UserNotificationPreference::wantsEmail($userId, $prefKey)) {
            $this->sendEmailIfConfigured($userId, $title, $message, $typeValue, $referenceType, $referenceId);
        }

        return $notif;
    }

    public function notifyGroup(
        int $groupId,
        string $title,
        string $message,
        string|NotificationType $type = 'info',
        ?string $referenceType = null,
        ?int $referenceId = null,
        ?string $category = null,
        ?int $exceptUserId = null
    ): void {
        $members = \App\Models\GroupMember::where('group_id', $groupId)
            ->where('status', 'active')
            ->where('user_id', '!=', $exceptUserId)
            ->get();
        foreach ($members as $member) {
            $this->notifyUser($member->user_id, $title, $message, $type, $referenceType, $referenceId, $category);
        }
    }

    public function notifyGroupRole(
        int $groupId,
        string $role,
        string $title,
        string $message,
        string|NotificationType $type = 'info',
        ?string $referenceType = null,
        ?int $referenceId = null,
        ?string $category = null
    ): void {
        $typeValue = $type instanceof NotificationType ? $type->value : $type;

        $users = User::whereHas('roles', fn ($q) => $q->where('name', $role))
            ->whereHas('groupMembers', fn ($q) => $q->where('group_id', $groupId)->where('status', 'active'))
            ->get();
        foreach ($users as $user) {
            $this->notifyUser($user->id, $title, $message, $typeValue, $referenceType, $referenceId, $category);
        }
    }

    public function markAsRead(int $notificationId): bool
    {
        return Notification::where('id', $notificationId)->update(['status' => 'read', 'read_at' => now()]);
    }

    public function markAllAsRead(int $userId): bool
    {
        return Notification::where('user_id', $userId)->where('status', 'unread')->update(['status' => 'read', 'read_at' => now()]);
    }

    public function getUserNotifications(int $userId, int $limit = 20)
    {
        return Notification::where('user_id', $userId)->latest()->limit($limit)->get();
    }

    public function getUnreadCount(int $userId): int
    {
        return Notification::where('user_id', $userId)->unread()->count();
    }

    protected function sendEmailIfConfigured(
        int $userId,
        string $title,
        string $message,
        string $type,
        ?string $referenceType,
        ?int $referenceId
    ): void {
        $user = User::find($userId);
        if (! $user || ! $user->email) {
            return;
        }

        try {
            Mail::to($user->email)->send(new NotificationMail($title, $message, $type, $referenceType, $referenceId));
        } catch (\Throwable $e) {
            Log::debug("Email notification failed: {$e->getMessage()}");
        }
    }
}
