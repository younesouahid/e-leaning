<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModuleRequest extends Model
{
    protected $fillable = [
        'status',
        'student_id',
        'module_id',
    ];

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function module()
    {
        return $this->belongsTo(Module::class, 'module_id');
    }
}
