<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Payment extends Model
{
    protected $fillable = [
        'user_course_id',
        'amount',
        'reference_number',
        'proof_of_payment', 
        'payment_status',
        'submitted_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'submitted_at' => 'datetime',
        ];
    }

    public function courses()
    {
        return $this->belongsTo(Course::class, 'user_course_id', 'id');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(PaymentReview::class, 'payment_id');
    }

    public function latestReview()
    {
        return $this->hasOne(PaymentReview::class, 'payment_id')->latestOfMany();
    }

    public function userCourse()
    {
        return $this->belongsTo(UserCourse::class, 'user_course_id', 'id');
    }

}