<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Auth\Middleware\EnsureEmailIsVerified;

class VerifiedForStudents
{
    public function handle(Request $request, Closure $next)
    {
        // Skip verified check for admin and professor
        if ($request->user() && $request->user()->hasAnyRole(['admin', 'professor'])) {
            return $next($request);
        }

        // Otherwise, use Laravel's default verified middleware
        return app(EnsureEmailIsVerified::class)->handle($request, $next);
    }
}
