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
        'phone',
        'avatar',
        'language',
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

    // Отношения
    public function franchises()
    {
        return $this->hasMany(Franchise::class);
    }

    public function applications()
    {
        return $this->hasMany(FranchiseApplication::class);
    }

    public function likes()
    {
        return $this->hasMany(FranchiseLike::class);
    }

    public function questions()
    {
        return $this->hasMany(FranchiseQuestion::class);
    }

    public function supportRequests()
    {
        return $this->hasMany(SupportRequest::class);
    }

    public function assignedSupportRequests()
    {
        return $this->hasMany(SupportRequest::class, 'assigned_to');
    }

    public function aiChatMessages()
    {
        return $this->hasMany(AiChatMessage::class);
    }
}

