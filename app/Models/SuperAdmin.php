<?php

namespace App\Models;

use App\Notifications\SuperAdminResetPassword;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class SuperAdmin extends Authenticatable
{
    use Notifiable;

    protected $attributes = ['is_active' => true];
    protected $fillable = ['name', 'email', 'password', 'is_active'];
    protected $hidden = ['password'];
    protected $casts = ['password' => 'hashed', 'is_active' => 'boolean'];

    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new SuperAdminResetPassword($token));
    }
}
