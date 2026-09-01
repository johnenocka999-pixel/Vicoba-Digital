<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MeetingActionTask extends Model
{
    use HasFactory;

    protected $fillable = [
        'meeting_id', 'assigned_to', 'title', 'description', 'due_date', 'status',
    ];

    protected $casts = [
        'due_date' => 'date',
    ];

    public function meeting()
    {
        return $this->belongsTo(Meeting::class);
    }

    public function assignedTo()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}
