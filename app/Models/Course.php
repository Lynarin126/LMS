<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = [
        'category_id',
        'title',
        'code',
        'description',
        'duration_hours',
        'fee',
        'start_date',
        'end_date',
        'is_active',
        'thumbnail',
    ];

    public function category()
    {
        return $this->belongsTo(CourseCategory::class, 'category_id');
    }

    public function lessons()
    {
        return $this->hasMany(LessonContent::class, 'course_id');
    }
}