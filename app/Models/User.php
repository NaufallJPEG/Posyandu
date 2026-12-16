<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'password', 'role', 'phone'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isAdmin(): bool { return $this->role === 'admin'; }
    public function isKader(): bool { return $this->role === 'kader'; }
    public function isPetugas(): bool { return $this->role === 'petugas'; }
    public function canManage(): bool { return in_array($this->role, ['admin', 'kader']); }

    public function roleLabel(): string
    {
        return match($this->role) {
            'admin' => 'Admin',
            'kader' => 'Kader Posyandu',
            'petugas' => 'Petugas Kesehatan',
            default => ucfirst($this->role ?? '-'),
        };
    }
}
