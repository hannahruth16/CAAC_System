<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class UserCourse extends Model
{
    protected $fillable = [
        'user_id',
        'course_id',
        'enrollment_status',
    ];

    public function latestSchedule(): HasOne
    {
        return $this->hasOne(
            TrainingSchedule::class,
            'user_course_id',
            'id'
        )->latestOfMany();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class, 'course_id', 'course_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'user_course_id');
    }

    public function latestPayment(): HasOne
    {
        return $this->hasOne(Payment::class, 'user_course_id')->latestOfMany();
    }

    public function trainingSchedules(): HasMany
    {
        return $this->hasMany(TrainingSchedule::class, 'user_course_id');
    }

    public function courses()
    {
        return $this->belongsTo(Course::class, 'course_id', 'course_id');
    }
}