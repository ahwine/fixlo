<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function savedGuides(): BelongsToMany
    {
        return $this->belongsToMany(RepairGuide::class, 'saved_guides')
            ->withPivot('created_at')
            ->orderByPivot('created_at', 'desc');
    }

    public function repairHistories(): HasMany
    {
        return $this->hasMany(RepairHistory::class)->latest();
    }

    public function authoredGuides(): HasMany
    {
        return $this->hasMany(RepairGuide::class, 'user_id')->latest();
    }

    public function userNotifications(): HasMany
    {
        return $this->hasMany(UserNotification::class, 'user_id')->latest('id');
    }
}
