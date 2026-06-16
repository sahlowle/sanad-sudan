<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Carbon; // ← must extend this

/**
 * @property int $id
 * @property string $name
 * @property string|null $phone
 * @property string $national_id
 * @property string|null $address
 * @property string $email
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['name', 'phone', 'national_id', 'address', 'email', 'birth_date', 'gender'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory;

    /**
     * @return HasMany<Bond, $this>
     */
    public function ownedBonds(): HasMany
    {
        return $this->hasMany(Bond::class, 'owner_user_id');
    }

    /**
     * @return HasMany<Bond, $this>
     */
    public function issuedBonds(): HasMany
    {
        return $this->hasMany(Bond::class, 'issuer_user_id');
    }

    /**
     * @return HasMany<Contract, $this>
     */
    public function contracts(): HasMany
    {
        return $this->hasMany(Contract::class);
    }

    /**
     * @return HasMany<LegalCase, $this>
     */
    public function legalCases(): HasMany
    {
        return $this->hasMany(LegalCase::class);
    }
}
