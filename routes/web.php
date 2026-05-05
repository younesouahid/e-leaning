<?php

use App\Models\CourseMaterial;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\RoleMiddleware;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\OptionController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\UserPageController;
use App\Http\Middleware\QuizOwnerMiddleware;
use App\Http\Middleware\VerifiedForStudents;
use App\Http\Controllers\ProfessorController;
use App\Http\Middleware\LessonOwnerMiddleware;
use App\Http\Middleware\ModuleOwnerMiddleware;
use App\Http\Controllers\ProgressionController;
use App\Http\Controllers\ModuleRequestController;
use App\Http\Middleware\AcceptedModuleMiddleware;
use App\Http\Controllers\CourseMaterialController;
use App\Http\Controllers\LessonRessourceController;

Route::middleware(['auth', VerifiedForStudents::class])->group(function () {

    //module
    Route::middleware([ModuleOwnerMiddleware::class])->group(function () {
        Route::resource('module', ModuleController::class)
            ->middleware(RoleMiddleware::class . ':admin,professor')
            ->withoutMiddlewareFor(['index', 'create', 'store'], ModuleOwnerMiddleware::class);
    });
    //module

    //course
    Route::resource('course', CourseController::class)
        ->middleware(RoleMiddleware::class . ':admin,professor');
    //course

    //courseMaterial
    Route::middleware([LessonOwnerMiddleware::class])->group(function () {
        Route::resource('lesson', CourseMaterialController::class)
            ->middleware(RoleMiddleware::class . ':admin,professor')
            ->withoutMiddlewareFor(['store', 'update', 'destroy'], LessonOwnerMiddleware::class);
    });
    Route::post('/lessons/{lesson}/complete', [CourseMaterialController::class, 'complete'])
        ->name('lessons.complete');
    //courseMaterial

    //ressource
    Route::resource('/ressource', LessonRessourceController::class);

    //ressource

    //comment
    Route::resource('comment', CommentController::class)
        ->middleware(RoleMiddleware::class . ':admin,professor');
    Route::post('/student/comment', [CommentController::class, 'storeStudent'])
        ->name('student.comment');
    Route::delete('/student/comment/{comment}', [CommentController::class, 'destroyStudent'])
        ->name('student.comment.destroy');
    //comment

    //student
    Route::resource('student', StudentController::class)
        ->middleware(RoleMiddleware::class . ':admin');
    //student

    //professor
    Route::resource('professor', ProfessorController::class)
        ->middleware(RoleMiddleware::class . ':admin');
    //professor

    //moduleRequest
    Route::resource('request', ModuleRequestController::class)
        ->middleware(RoleMiddleware::class . ':admin,professor');
    Route::post('/requestt/post', [ModuleRequestController::class, 'storeRequest'])->name('store.request');
    //moduleRequest

    //progression
    Route::get('/progression', [ProgressionController::class, 'index'])
        ->name('index.progress')
        ->middleware(RoleMiddleware::class . ':admin,professor');
    //progression

    //quiz
    Route::middleware(QuizOwnerMiddleware::class)->group(function () {
        Route::resource('quiz', QuizController::class)
            ->middleware(RoleMiddleware::class . ':admin,professor')
            ->withoutMiddlewareFor(['store', 'update', 'destroy'], QuizOwnerMiddleware::class);
    });
    //quiz

    //question
    Route::resource('question', QuestionController::class)
        ->middleware(RoleMiddleware::class . ':admin,professor');
    //question

    //option
    Route::resource('option', OptionController::class)
        ->middleware(RoleMiddleware::class . ':admin,professor');
    //option

    //welcome
    Route::get('/', [WelcomeController::class, 'showHome'])
        ->name('welcome.home')
        ->withoutMiddleware(['auth', VerifiedForStudents::class]);
    Route::get('/about', [WelcomeController::class, 'showAbout'])
        ->name('welcome.about')
        ->withoutMiddleware(['auth', VerifiedForStudents::class]);
    Route::get('/contact', [WelcomeController::class, 'showContact'])
        ->name('welcome.contact')
        ->withoutMiddleware(['auth', VerifiedForStudents::class]);
    //welcome

    //UserPage
    Route::get('/home', [UserPageController::class, 'showHome'])
        ->name('user.home');
    Route::get('/modules', [UserPageController::class, 'showModules'])
        ->name('student.modules')
        ->middleware(RoleMiddleware::class . ':student');
    Route::get('/progress', [UserPageController::class, 'showProgress'])
        ->name('student.progress')
        ->middleware(RoleMiddleware::class . ':student');
    Route::get('/application', [UserPageController::class, 'showApplication'])
        ->name('student.application')
        ->middleware(RoleMiddleware::class . ':student');
    Route::get('/module/{id}/info', [UserPageController::class, 'showModuleInfo'])
        ->name('module.info')
        ->middleware(RoleMiddleware::class . ':student');

    Route::middleware([AcceptedModuleMiddleware::class])->group(function () {
        Route::get('/m/{id}/courses', [UserPageController::class, 'showModuleCourses'])
            ->name('module.courses')
            ->middleware(RoleMiddleware::class . ':student');
        Route::get('m/{module_id}/c/{lesson_id}/lesson', [UserPageController::class, 'showCourseLesson'])
            ->name('course.lesson')
            ->middleware(RoleMiddleware::class . ':student');
        Route::get('m/{module_id}/q/{quiz_id}/quiz', [UserPageController::class, 'showCourseQuiz'])
            ->name('course.quiz')
            ->middleware(RoleMiddleware::class . ':student');
    });
    //UserPage
    Route::post('/quiz/{quiz}/submit', [QuizController::class, 'submitQuiz'])->name('quiz.submit');
});

Route::post('/contact', [ContactController::class, 'send'])->name('message.send');


Route::get('/dashboard', function () {
    return view('user.home');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
require __DIR__ . '/auth.php';
