<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Wilayah extends Model
{
    use HasUuids;

    protected $table = 'wilayah';

    protected $fillable = [
        'church_location_id', 'stasi_id', 'code', 'name', 'wilayah_type',
        'sort_order', 'verification_status', 'is_active',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function churchLocation(): BelongsTo
    {
        return $this->belongsTo(ChurchLocation::class);
    }

    public function stasi(): BelongsTo
    {
        return $this->belongsTo(Stasi::class);
    }

    public function lingkungan(): HasMany
    {
        return $this->hasMany(Lingkungan::class);
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }
}
