<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Group extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'contribution_minimum',
        'social_fund_amount',
        'registration_fee',
        'max_members',
        'rules',
        'interest_rate',
        'start_date',
        'status',
    ];

    protected $casts = [
        'contribution_minimum' => 'decimal:2',
        'social_fund_amount' => 'decimal:2',
        'registration_fee' => 'decimal:2',
        'interest_rate' => 'decimal:2',
        'start_date' => 'date',
        'max_members' => 'integer',
    ];

    public function users()
    {
        return $this->belongsToMany(User::class, 'group_members')
            ->withPivot(['status', 'role_id', 'joined_at'])
            ->withTimestamps();
    }

    public function groupMembers()
    {
        return $this->hasMany(GroupMember::class);
    }

    /** Alias of groupMembers() */
    public function members()
    {
        return $this->hasMany(GroupMember::class);
    }

    public function contributions()
    {
        return $this->hasMany(Contribution::class);
    }

    public function loans()
    {
        return $this->hasMany(Loan::class);
    }

    public function transactions()
    {
        return $this->hasMany(TransactionLedger::class);
    }

    public function fines()
    {
        return $this->hasMany(Fine::class);
    }

    public function meetings()
    {
        return $this->hasMany(Meeting::class);
    }

}
