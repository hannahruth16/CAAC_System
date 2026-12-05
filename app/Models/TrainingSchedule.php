<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrainingSchedule extends Model
{
    protected $table = 'training_schedules';

    protected $fillable = [
        'user_course_id',
        'webinar_date',
        'start_time',
        'end_time',
        'webinar_link',
        'assessment_enabled',
        'assigned_by',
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
        return $this->belongsTo(UserCourse::class, 'user_course_id', 'id');
    }

    public function assignedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by', 'user_id');
    }
}