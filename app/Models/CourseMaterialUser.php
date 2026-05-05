<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseMaterialUser extends Model
{
    protected $fillable = [
        'student_id',
        'course_material_id',
        'completed_at',
    ];

   
    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function courseMaterial()
    {
        return $this->belongsTo(CourseMaterial::class, 'course_material_id');
    }
}
