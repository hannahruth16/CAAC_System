<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrainingSchedule extends Model
{
    protected $fillable = [
        'user_course_id',
        'webinar_date',
        'start_time',
        'end_time',
        'webinar_link',
        'scheduled_by',
        'assessment_enabled',
    ];

    protected function casts(): array
    {
        return [
            'webinar_date' => 'date',
            'assessment_enabled' => 'boolean',
        ];
    }

    public function userCourse(): BelongsTo
    {
        return $this->belongsTo(UserCourse::class, 'user_course_id');
    }

    public function scheduler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'scheduled_by', 'user_id');
    }
}