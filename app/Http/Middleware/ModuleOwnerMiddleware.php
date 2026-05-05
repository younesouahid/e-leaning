<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\Module;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class ModuleOwnerMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        // Allow admin to view everything
        if ($request->user()->hasRole('admin')) {
            return $next($request);
        }

        // Get module ID from route
        $moduleId = $request->route('module'); // this is a string like "2"

        // Fetch the module
        $module = Module::find($moduleId);

        if (!$module) {
            abort(404, 'Module not found.');
        }

        // Check ownership
        if ($module->professor_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }

        return $next($request);
    }
}
