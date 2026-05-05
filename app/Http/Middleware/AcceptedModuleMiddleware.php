<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\ModuleRequest;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AcceptedModuleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $moduleId = $request->route('id');
        $moduleId2 = $request->route('module_id');

        $accepted = ModuleRequest::where('module_id',  $moduleId ?? $moduleId2)
            ->where('student_id', Auth::id())
            ->where('status', 'accepted')
            ->exists();

        if (!$accepted) {
            abort(403, 'Unauthorized access.');
        }

        return $next($request);
    }
}
