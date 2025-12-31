<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'price',
        'discounted_price',
        'thumbnail',
        'instructor_id',
        'category_id',
        'level',
        'language',
        'type',              // online / onsite
        'location',
        'duration_minutes',
        'students_count',
        'video_count',
        'status',
        'material_link',
        'max_students',
        'approval_status',
    ];
    public function instructor()
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function lessons()
    {
        return $this->hasMany(Lesson::class);
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    public function students()
    {
        return $this->belongsToMany(
            User::class,       // Related model
            'enrollments',     // Pivot table
            'course_id',       // FK in pivot pointing to THIS model
            'user_id'          // FK in pivot pointing to User
        )
            ->withPivot('learning_mode', 'progress', 'enrolled_at', 'completed_at')
            ->withTimestamps();
    }


    public function marks()
    {
        return $this->hasMany(Marks::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendances::class);
    }
}
