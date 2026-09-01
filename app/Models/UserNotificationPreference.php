<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserNotificationPreference extends Model
{
    protected $fillable = [
        'user_id', 'notification_type', 'email', 'in_app',
    ];

    protected $casts = [
        'email' => 'boolean',
        'in_app' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function wantsEmail(int $userId, string $type = '*'): bool
    {
        $pref = static::where('user_id', $userId)
            ->where('notification_type', $type)
            ->first();
        if ($pref) {
            return $pref->email;
        }
        $wildcard = static::where('user_id', $userId)
            ->where('notification_type', '*')
            ->first();

        return $wildcard ? $wildcard->email : true;
    }

    public static function wantsInApp(int $userId, string $type = '*'): bool
    {
        $pref = static::where('user_id', $userId)
            ->where('notification_type', $type)
            ->first();
        if ($pref) {
            return $pref->in_app;
        }
        $wildcard = static::where('user_id', $userId)
            ->where('notification_type', '*')
            ->first();

        return $wildcard ? $wildcard->in_app : true;
    }
}
