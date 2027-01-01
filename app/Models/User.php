<?php

namespace App\Models;

use App\Services\RbacService;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const STATUS_PENDING = 'pending_verification';

    public const STATUS_ACTIVE = 'active';

    public const STATUS_SUSPENDED = 'suspended';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'status',
        'is_verified',
        'verified_at',
        'last_login_at',
        'last_login_ip',
    ];

    /**
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'is_verified' => 'boolean',
            'password' => 'hashed',
        ];
    }

    public function roleAssignments(): HasMany
    {
        return $this->hasMany(UserRole::class);
    }

    public function permissionSetAssignments(): HasMany
    {
        return $this->hasMany(UserPermissionSet::class);
    }

    public function permissionOverrides(): HasMany
    {
        return $this->hasMany(UserPermissionOverride::class);
    }

    public function isActiveAndVerified(): bool
    {
        return $this->status === self::STATUS_ACTIVE && $this->is_verified === true;
    }

    public function hasRole(string $roleCode, ?string $scopeType = null, ?string $scopeId = null): bool
    {
        return app(RbacService::class)->hasRole($this, $roleCode, $scopeType, $scopeId);
    }

    public function hasPermission(string $permissionCode, ?string $scopeType = null, ?string $scopeId = null): bool
    {
        return app(RbacService::class)->hasPermission($this, $permissionCode, $scopeType, $scopeId);
    }

    public function hasPermissionSet(string $setCode, ?string $scopeType = null, ?string $scopeId = null): bool
    {
        return app(RbacService::class)->hasPermissionSet($this, $setCode, $scopeType, $scopeId);
    }
}
