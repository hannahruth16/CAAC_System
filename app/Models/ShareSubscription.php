<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ShareSubscription extends Model
{
    protected $primaryKey = 'share_subscription_id';

    protected $fillable = [
        'user_id',
        'registration_id',
        'payment_purpose',
        'declared_amount',
        'payment_channel',
        'transaction_ref_no',
        'proof_of_payment',
        'status',
        'admin_remarks',
        'verified_by',
        'verified_at',
    ];

    protected $casts = [
        'declared_amount' => 'decimal:2',
        'verified_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function registration(): BelongsTo
    {
        return $this->belongsTo(Registration::class, 'registration_id', 'registration_id');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by', 'user_id');
    }
    
    public function reviews(): HasMany
    {
        return $this->hasMany(
            ShareSubscriptionReview::class,
            'share_subscription_id',
            'share_subscription_id'
        )->latest('reviewed_at');
    }
}