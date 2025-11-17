<?php

namespace App\Models;

use App\Enums\UserRole;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'catalogo_servicios_usuarios';

    protected $fillable = [
        'username',
        'email',
        'password',
        'full_name',
        'role',
        'active',
        'last_accessed_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'role' => UserRole::class,
            'active' => 'boolean',
            'last_accessed_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function createdServices(): HasMany
    {
        return $this->hasMany(Service::class, 'created_by_id');
    }

    public function updatedServices(): HasMany
    {
        return $this->hasMany(Service::class, 'updated_by_id');
    }

    public function requests(): HasMany
    {
        return $this->hasMany(ServiceRequest::class, 'user_id');
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class, 'user_id');
    }
}
