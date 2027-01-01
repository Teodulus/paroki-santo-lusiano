<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Person extends Model
{
    use HasUuids, SoftDeletes;

    protected $table = 'people';

    protected $fillable = [
        'code', 'full_name', 'normalized_name', 'title_prefix',
        'birth_date', 'gender', 'possible_duplicate', 'duplicate_group_key',
        'review_notes', 'verification_status', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'possible_duplicate' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }
}
