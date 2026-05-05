<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;


use Spatie\Permission\Traits\HasRoles;
use App\Notifications\CustomVerifyEmail;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Notifications\ResetPasswordNotification;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;


/**
 * @method bool hasRole(string|array $roles)
 * @method \Spatie\Permission\Models\Role[] getRoleNames()
 * @method void assignRole(string|array ...$roles)
 * @method void removeRole(string|array $role)
 */


class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'image',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function modules()
    {
        return $this->hasMany(Module::class, 'professor_id');
    }

    public function quizResults()
    {
        return $this->hasMany(QuizResult::class, 'student_id');
    }

    public function moduleRequests()
    {
        return $this->hasMany(ModuleRequest::class, 'student_id');
    }

    public function progressions()
    {
        return $this->hasMany(Progression::class, 'student_id');
    }

    public function comments()
    {
        return $this->hasMany(Comment::class, 'user_id');
    }

    public function completedMaterials()
    {
        return $this->hasMany(CourseMaterialUser::class, 'student_id');
    }

    public function moduleProgress(Module $module)
    {
        // Total lessons (course materials) in this module
        $totalMaterials = $module->courseMaterials()->count();

        if ($totalMaterials === 0) return 0;

        // Count completed lessons for this student in this module
        $completedMaterials = CourseMaterialUser::where('student_id', $this->id)
            ->whereIn('course_material_id', $module->courseMaterials->pluck('id'))
            ->count();

        // Calculate percentage
        return round(($completedMaterials / $totalMaterials) * 100, 2);
    }

    public function sendEmailVerificationNotification()
    {
        $this->notify(new CustomVerifyEmail());
    }


public function sendPasswordResetNotification($token)
{
    $this->notify(new ResetPasswordNotification($token));
}

}
