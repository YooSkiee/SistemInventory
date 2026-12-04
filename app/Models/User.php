<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name', 'username', 'email', 'password', 'role_id', 'status'
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    // Helper cek hak akses modul (view, create, update, delete)
    public function hasPermission(string $module, string $action = 'view'): bool
    {
        if (!$this->role) return false;
        if ($this->role->name === 'Admin') return true; // Proteksi Diagram 3b

        $column = 'can_' . $action;
        return $this->role->permissions()
            ->where('module', $module)
            ->where($column, true)
            ->exists();
    }
}