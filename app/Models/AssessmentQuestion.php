<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssessmentQuestion extends Model
{
    protected $primaryKey = 'question_id';

    protected $fillable = [
        'assessment_id',
        'question_text',
        'question_type',
        'points',
        'order_number',
    ];

    public function assessment()
    {
        return $this->belongsTo(
            Assessment::class,
            'assessment_id',
            'assessment_id'
        );
    }

    public function choices()
    {
        return $this->hasMany(
            AssessmentChoice::class,
            'question_id',
            'question_id'
        )->orderBy('order_number');
    }

    public function attemptSelections()
    {
        return $this->hasMany(AssessmentAttemptQuestion::class, 'question_id', 'question_id');
    }
}