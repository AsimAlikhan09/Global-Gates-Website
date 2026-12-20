<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const MAX_ADMINS = 3;

    /**
     * @var array<int, string>
     */
    protected $fillable = ['name', 'email', 'password', 'role', 'last_login_at'];

    /**
     * @var array<int, string>
     */
    protected $hidden = ['password', 'remember_token'];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Owners and managers run the office: users, settings, exports and archiving.
     */
    public function managesOffice(): bool
    {
        return $this->isOwner() || $this->role === 'manager';
    }

    public function isOwner(): bool
    {
        return $this->role === 'owner';
    }
}
