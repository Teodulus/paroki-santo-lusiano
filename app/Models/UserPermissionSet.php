<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserPermissionSet extends Model
{
    protected $fillable = [
        'user_id',
        'permission_set_id',
        'scope_type',
        'scope_id',
        'valid_from',
        'valid_until',
        'is_active',
        'granted_by',
        'reason',
    ];

    protected function casts(): array
    {
        return [
            'valid_from' => 'datetime',
            'valid_until' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function permissionSet(): BelongsTo
    {
        return $this->belongsTo(PermissionSet::class);
    }

    public function granter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'granted_by');
    }

    public function isCurrentlyValid(): bool
    {
        if (! $this->is_active) {
            return false;
        }

        $now = now();
        if ($this->valid_from && $this->valid_from->gt($now)) {
            return false;
        }
        if ($this->valid_until && $this->valid_until->lt($now)) {
            return false;
        }

        return true;
    }
}
