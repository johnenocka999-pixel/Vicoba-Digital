<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'sex',
        'location',
        'profile_photo',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
    ];

    public function roles()
    {
        return $this->belongsToMany(Role::class)->withTimestamps();
    }

    public function hasRole(string $role): bool
    {
        return $this->roles->contains('name', $role);
    }

    public function groups()
    {
        return $this->belongsToMany(Group::class, 'group_members')
            ->withPivot(['status', 'role_id', 'joined_at'])
            ->withTimestamps();
    }

    public function groupMembers()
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

    public function guaranteedLoans()
    {
        return $this->hasMany(LoanGuarantor::class)->with('loan');
    }

    public function transactions()
    {
        return $this->hasMany(TransactionLedger::class);
    }

    public function fines()
    {
        return $this->hasMany(Fine::class);
    }

    public function vicobaNotifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function auditLogs()
    {
        return $this->hasMany(AuditLog::class);
    }

    public function notificationPreferences()
    {
        return $this->hasMany(UserNotificationPreference::class);
    }

    public function createdMeetings()
    {
        return $this->hasMany(Meeting::class, 'created_by');
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function getProfilePhotoUrlAttribute(): string
    {
        if ($this->profile_photo) {
            return asset('storage/'.$this->profile_photo);
        }

        return '';
    }

    public function getInitialAttribute(): string
    {
        return strtoupper(substr($this->name, 0, 1));
    }

    public function getMaxLoanAmount(int $groupId): float
    {
        $totalContributions = Contribution::where('user_id', $this->id)
            ->where('group_id', $groupId)
            ->where('status', 'confirmed')
            ->where('type', 'weekly')
            ->sum('amount');

        $activeLoanPrincipal = Loan::where('user_id', $this->id)
            ->where('group_id', $groupId)
            ->whereIn('status', ['active', 'approved'])
            ->sum('amount');

        return max(0, $totalContributions - $activeLoanPrincipal);
    }
}
