<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\User;
use App\Models\Course;
use App\Models\Module;
use Illuminate\Http\Request;
use App\Models\ModuleRequest;
use App\Models\CourseMaterial;
use App\Models\QuizResult;
use Illuminate\Support\Facades\Auth;

class UserPageController extends Controller
{
    public function showHome(Request $request)
    {
        $count_students = User::role('student')->count();
        $count_professors = User::role('professor')->count();
        $count_modules = Module::count();

        // Get search query
        $search = $request->input('search');

        // Fetch modules with optional search
        $modules = Module::when($search, function ($query, $search) {
            return $query->where('name', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%")
                ->orWhere('category', 'like', "%{$search}%");
        })->paginate(9);

        $modules2 = Module::latest()->take(4)->get();


        // Keep search query in pagination links
        $modules->appends($request->all());

        return view('user.home', compact('modules', 'count_students', 'count_professors', 'count_modules', 'modules2'));
    }

    public function showModules()
    {
        $module_requests = ModuleRequest::where('student_id', Auth::id())
            ->where('status', 'accepted')->paginate(9);
        return view('user.modules', compact('module_requests'));
    }

    public function showProgress()
    {
        $module_requests = ModuleRequest::where('student_id', Auth::id())
            ->where('status', 'accepted')->paginate(10);
        return view('user.progress', compact('module_requests'));
    }

    public function showApplication()
    {
        $module_requests = ModuleRequest::where('student_id', Auth::id())->paginate(10);
        return view('user.application', compact('module_requests'));
    }

    public function showModuleInfo($id)
    {
        $module = Module::findOrFail($id);
        $hasApplied = ModuleRequest::where('module_id', $id)
            ->where('student_id', Auth::id())
            ->exists();
        if ($hasApplied) {
            $status = ModuleRequest::where('module_id', $id)
                ->where('student_id', Auth::id())->value('status');
            return view('module.info', compact('module', 'hasApplied', 'status'));
        }
        return view('module.info', compact('module', 'hasApplied'));
    }

    public function showModuleCourses($id)
    {
        $courses = Course::where('module_id', $id)->get();
        return view('user.welcome_course', compact('courses'));
    }

    public function showCourseLesson($module_id, $lesson_id)
    {
        $module = Module::findOrFail($module_id);
        $courses = Course::where('module_id', $module_id)->get();
        $lesson = CourseMaterial::findOrFail($lesson_id);
        return view('user.lesson', compact('courses', 'lesson', 'module'));
    }

    public function showCourseQuiz($module_id, $quiz_id)
    {
        $module = Module::findOrFail($module_id);
        $courses = Course::where('module_id', $module_id)->get();
        $quiz = Quiz::findOrFail($quiz_id);
        $result = QuizResult::where('student_id', Auth::id())
            ->where('quiz_id', $quiz_id)
            ->get();
        return view('user.quiz', compact('module', 'courses', 'quiz', 'result'));
    }
}
