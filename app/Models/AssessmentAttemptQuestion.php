<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssessmentAttemptQuestion extends Model
{
    protected $table = 'assessment_attempt_questions';

    protected $primaryKey = 'id';

    protected $fillable = [
        'attempt_id',
        'question_id',
        'order_number',
    ];

    public function attempt()
    {
        return $this->belongsTo(
            AssessmentAttempt::class,
            'attempt_id',
            'attempt_id'
        );
    }

    public function question()
    {
        return $this->belongsTo(
            AssessmentQuestion::class,
            'question_id',
            'question_id'
        );
    }
}