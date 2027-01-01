<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Stasi extends Model
{
    use HasUuids;

    protected $table = 'stasi';

    protected $fillable = [
        'church_location_id', 'code', 'name', 'sort_order',
        'verification_status', 'is_active',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function churchLocation(): BelongsTo
    {
        return $this->belongsTo(ChurchLocation::class);
    }

    public function wilayah(): HasMany
    {
        return $this->hasMany(Wilayah::class);
    }
}
