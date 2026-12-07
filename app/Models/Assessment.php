<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Assessment extends Model
{
    protected $primaryKey = 'assessment_id';

    protected $fillable = [
        'course_id',
        'assessment_code',
        'assessment_title',
        'description',
        'assessment_type',
        'question_limit',
        'status',
        'passing_score',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'passing_score' => 'decimal:2',
    ];

    /**
     * Assessment belongs to a course.
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class, 'course_id', 'course_id');
    }

    /**
     * User who created the assessment.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'user_id');
    }

     /**
     * User who last updated the assessment.
     */

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by', 'user_id');
    }

    public function questions()
    {
        return $this->hasMany(AssessmentQuestion::class, 'assessment_id', 'assessment_id')->orderBy('order_number');
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(AssessmentAttempt::class, 'assessment_id', 'assessment_id');
    }

}
