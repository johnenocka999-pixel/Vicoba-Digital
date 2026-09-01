<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class MeetingCheckinToken extends Model
{
    use HasFactory;

    protected $fillable = [
        'meeting_id',
        'token',
        'expires_at',
        'used',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'used' => 'boolean',
    ];

    public function meeting()
    {
        return $this->belongsTo(Meeting::class);
    }

    public static function generateFor(Meeting $meeting): self
    {
        return static::create([
            'meeting_id' => $meeting->id,
            'token' => Str::random(64),
            'expires_at' => now()->addHours(24),
        ]);
    }

    public function isExpired(): bool
    {
        return $this->expires_at->isPast();
    }

    public function isValid(): bool
    {
        return ! $this->used && ! $this->isExpired();
    }
}
