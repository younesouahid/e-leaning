<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\Quiz;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class QuizOwnerMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()->hasRole('admin')) {
            return $next($request);
        }


        $quizId = $request->route('quiz');


        $quiz = Quiz::find($quizId);

        if (!$quiz) {
            abort(404, 'Lesson not found.');
        }


        if ($quiz->course->module->professor->id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }

        return $next($request);
    }
}
