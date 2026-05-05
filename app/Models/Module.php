<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    protected $fillable = [
        'name',
        'description',
        'category',
        'price',
        'image',
        'professor_id',
    ];

    public function professor()
    {
        return $this->belongsTo(User::class, 'professor_id');
    }

    public function courses()
    {
        return $this->hasMany(Course::class);
    }

    public function moduleRequests()
    {
        return $this->hasMany(ModuleRequest::class);
    }

    public function progressions()
    {
        return $this->hasMany(Progression::class);
    }

    public function courseMaterials()
    {
        return $this->hasManyThrough(CourseMaterial::class, Course::class);
    }
}
