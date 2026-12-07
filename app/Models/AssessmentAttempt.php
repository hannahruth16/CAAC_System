<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AssessmentAttempt extends Model
{
    protected $primaryKey = 'attempt_id';

    protected $fillable = [
        'assessment_id',
        'user_id',
        'attempt_number',
        'total_questions',
        'total_points',
        'earned_points',
        'score_percentage',
        'result',
        'status',
        'started_at',
        'submitted_at',
    ];

    protected $casts = [
        'total_points' => 'decimal:2',
        'earned_points' => 'decimal:2',
        'score_percentage' => 'decimal:2',
        'started_at' => 'datetime',
        'submitted_at' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | Assessment Relationship
    |--------------------------------------------------------------------------
    */
    public function assessment(): BelongsTo
    {
        return $this->belongsTo(Assessment::class, 'assessment_id', 'assessment_id');
    }

    /*
    |--------------------------------------------------------------------------
    | User Relationship
    |--------------------------------------------------------------------------
    */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    /*
    |--------------------------------------------------------------------------
    | Answers Relationship
    |--------------------------------------------------------------------------
    */
    public function answers(): HasMany
    {
        return $this->hasMany(AssessmentAnswer::class, 'attempt_id', 'attempt_id');
    }

    /*
    |--------------------------------------------------------------------------
    | Check if Attempt is Submitted
    |--------------------------------------------------------------------------
    */
    public function isSubmitted(): bool
    {
        return $this->status === 'Submitted';
    }

    /*
    |--------------------------------------------------------------------------
    | Check if Attempt is Passed
    |--------------------------------------------------------------------------
    */
    public function isPassed(): bool
    {
        return $this->result === 'Passed';
    }

    public function selectedQuestions()
    {
        return $this->hasMany(AssessmentAttemptQuestion::class, 'attempt_id', 'attempt_id')->orderBy('order_number');
    }
}