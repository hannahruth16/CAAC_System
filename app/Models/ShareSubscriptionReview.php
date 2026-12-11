<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShareSubscriptionReview extends Model
{
    protected $primaryKey = 'share_subscription_review_id';

    protected $fillable = [
        'share_subscription_id',
        'reviewed_by',
        'decision',
        'remarks',
        'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'reviewed_at' => 'datetime',
        ];
    }

    public function shareSubscription(): BelongsTo
    {
        return $this->belongsTo(
            ShareSubscription::class,
            'share_subscription_id',
            'share_subscription_id'
        );
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'reviewed_by',
            'user_id'
        );
    }
}