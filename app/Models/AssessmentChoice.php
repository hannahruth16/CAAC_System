<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssessmentChoice extends Model
{
    protected $primaryKey = 'choice_id';

    protected $fillable = [
        'question_id',
        'choice_text',
        'is_correct',
        'order_number',
    ];

    protected $casts = [
        'is_correct' => 'boolean',
    ];

    public function question()
    {
        return $this->belongsTo(
            AssessmentQuestion::class,
            'question_id',
            'question_id'
        );
    }
}