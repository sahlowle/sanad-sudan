<?php

namespace App\Models;

use Database\Factories\BondFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $owner_user_id
 * @property int|null $issuer_user_id
 * @property string $bond_number
 * @property string $type
 * @property string $issue_country
 * @property string|null $issue_city
 * @property string $payment_country
 * @property string|null $payment_city
 * @property int $approval_period_days
 * @property string $currency
 * @property string $value
 * @property string $due_type
 * @property Carbon $gregorian_due_date
 * @property string|null $hijri_due_date
 * @property string|null $reason
 * @property string $status
 * @property Carbon|null $approved_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable([
    'owner_user_id',
    'issuer_user_id',
    'bond_number',
    'type',
    'issue_country',
    'issue_city',
    'payment_country',
    'payment_city',
    'approval_period_days',
    'currency',
    'value',
    'due_type',
    'gregorian_due_date',
    'hijri_due_date',
    'reason',
    'status',
    'approved_at',
    'creator_id',
    'amount',
    'due_date_gregorian',
    'due_date_hijri',
])]
class Bond extends Model
{
    /** @use HasFactory<BondFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'approval_period_days' => 'integer',
            'value' => 'decimal:2',
            'gregorian_due_date' => 'date',
            'approved_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_user_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function issuer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'issuer_user_id');
    }

    /**
     * @return HasMany<LegalCase, $this>
     */
    public function legalCases(): HasMany
    {
        return $this->hasMany(LegalCase::class);
    }
}
