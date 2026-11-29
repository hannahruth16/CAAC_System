<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\BelongsToMany;
use Illuminate\Database\Eloquent\HasMany;

class Course extends Model
{
    protected $primaryKey = 'course_id';
    protected $fillable = [
        'course_code',
        'course_name',
        'course_description',
        'course_amount',
        'course_status',
        'course_version',
        'is_mandatory'
    ];

    protected $casts = [
        'course_amount' => 'decimal:2',
        'is_mandatory' => 'boolean'
    ];

    
}
