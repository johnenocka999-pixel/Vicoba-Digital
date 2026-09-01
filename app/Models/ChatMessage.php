<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChatMessage extends Model
{
    use HasFactory;

    protected $fillable = [
        'group_id',
        'user_id',
        'reply_to_id',
        'message',
        'attachment_path',
        'attachment_type',
        'attachment_name',
    ];

    public function group()
    {
        return $this->belongsTo(Group::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function replyTo()
    {
        return $this->belongsTo(self::class, 'reply_to_id')->with('user');
    }

    public function replies()
    {
        return $this->hasMany(self::class, 'reply_to_id');
    }

    public function reactions()
    {
        return $this->hasMany(ChatMessageReaction::class, 'chat_message_id');
    }
}
