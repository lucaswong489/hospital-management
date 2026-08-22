<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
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
    public function employee()
{
    return $this->hasOne(Employee::class);
}

    // Named appNotifications (not notifications) to avoid colliding with the
    // Notifiable trait's own notifications() relation, which expects Laravel's
    // built-in database-notification schema — this app's notifications table
    // is a separate, simpler custom schema (see App\Models\Notification).
    public function appNotifications()
    {
        return $this->hasMany(Notification::class)->latest();
    }
}
