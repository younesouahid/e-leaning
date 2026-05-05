<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LessonResource extends Model
{
    use HasFactory;

    protected $fillable = [
        'lesson_id',
        'title',
        'path'
    ];

    public function courseMaterial()
    {
        return $this->belongsTo(CourseMaterial::class);
    }
}
