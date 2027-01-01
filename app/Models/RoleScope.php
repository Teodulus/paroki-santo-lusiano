<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RoleScope extends Model
{
    use HasUuids;

    protected $fillable = ['user_role_id', 'scope_type', 'scope_id', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function userRole(): BelongsTo
    {
        return $this->belongsTo(UserRole::class);
    }
}
