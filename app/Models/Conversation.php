<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Conversation extends Model
{
    use HasFactory;

    protected $fillable = ['user_one_id', 'user_two_id', 'last_message_id', 'last_message_at'];

    protected $casts = [
        'last_message_at' => 'datetime',
    ];

    public function userOne(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_one_id');
    }

    public function userTwo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_two_id');
    }

    public function lastMessage(): BelongsTo
    {
        return $this->belongsTo(PersonalMessage::class, 'last_message_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(PersonalMessage::class)->orderBy('created_at', 'asc');
    }

    public function otherUser(int $userId): User
    {
        return $this->user_one_id === $userId ? $this->userTwo : $this->userOne;
    }

    public function getOtherUserId(int $userId): int
    {
        return $this->user_one_id === $userId ? $this->user_two_id : $this->user_one_id;
    }

    public function unreadCount(int $userId): int
    {
        return $this->messages()
            ->where('user_id', '!=', $userId)
            ->where('is_read', false)
            ->count();
    }

    public static function findOrCreateBetween(int $userId, int $otherUserId): self
    {
        $minId = min($userId, $otherUserId);
        $maxId = max($userId, $otherUserId);

        return static::firstOrCreate(
            ['user_one_id' => $minId, 'user_two_id' => $maxId],
            ['user_one_id' => $minId, 'user_two_id' => $maxId]
        );
    }
}
