<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Person extends Model
{
    use HasUuids, SoftDeletes;

    protected $table = 'people';

    protected $fillable = [
        'code', 'full_name', 'normalized_name', 'title_prefix',
        'birth_date', 'birth_place', 'gender', 'marital_status',
        'membership_status', 'joined_at', 'possible_duplicate',
        'duplicate_group_key', 'review_notes', 'verification_status', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'joined_at' => 'date',
            'possible_duplicate' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    public function familyMemberships(): HasMany
    {
        return $this->hasMany(FamilyMember::class);
    }

    public function contacts(): HasMany
    {
        return $this->hasMany(PersonContact::class);
    }

    public function addresses(): HasMany
    {
        return $this->hasMany(PersonAddress::class);
    }

    public function currentAddress(): HasOne
    {
        return $this->hasOne(PersonAddress::class)->where('is_current', true)->latestOfMany();
    }
}
