<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssessmentAnswer extends Model
{
    protected $primaryKey = 'answer_id';

    protected $fillable = [
        'attempt_id',
        'question_id',
        'choice_id',
        'is_correct',
        'points_earned',
    ];

    protected $casts = [
        'is_correct' => 'boolean',
        'points_earned' => 'decimal:2',
    ];

    /*
    |--------------------------------------------------------------------------
    | Assessment Attempt Relationship
    |--------------------------------------------------------------------------
    */
    public function attempt(): BelongsTo
    {
        return $this->belongsTo(
            AssessmentAttempt::class,
            'attempt_id',
            'attempt_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Question Relationship
    |--------------------------------------------------------------------------
    */
    public function question(): BelongsTo
    {
        return $this->belongsTo(
            AssessmentQuestion::class,
            'question_id',
            'question_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Selected Choice Relationship
    |--------------------------------------------------------------------------
    */
    public function choice(): BelongsTo
    {
        return $this->belongsTo(
            AssessmentChoice::class,
            'choice_id',
            'choice_id'
        );
    }
}