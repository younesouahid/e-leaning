<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseMaterial extends Model
{
    protected $fillable = [
        'title',
        'description',
        'path',
        'course_id',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function completions()
    {
        return $this->hasMany(CourseMaterialUser::class, 'course_material_id');
    }

    public function resources()
    {
        return $this->hasMany(LessonResource::class, 'lesson_id');
    }
}
