<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lingkungan extends Model
{
    use HasUuids;

    protected $table = 'lingkungan';

    protected $fillable = [
        'wilayah_id', 'number', 'code', 'name', 'area_description',
        'verification_status', 'is_active',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function wilayah(): BelongsTo
    {
        return $this->belongsTo(Wilayah::class);
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    public function families(): HasMany
    {
        return $this->hasMany(Family::class);
    }
}
