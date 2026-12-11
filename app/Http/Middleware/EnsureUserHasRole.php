<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    /**
     * Handle an incoming request.
     *
     * Usage: ->middleware('role:Patient') or ->middleware('role:Staff')
     * or for staff sub-types: ->middleware('role:Dentist') / ->middleware('role:Admin')
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            abort(403, 'You must be logged in to access this page.');
        }

        foreach ($roles as $role) {
            if ($role === 'Patient' && $user->Role === 'Patient') {
                return $next($request);
            }

            if ($role === 'Staff' && $user->Role === 'Staff') {
                return $next($request);
            }

            if ($role === 'Dentist' && $user->Role === 'Staff' && $user->staff && $user->staff->dentist) {
                return $next($request);
            }

            if ($role === 'Admin' && $user->Role === 'Staff' && $user->staff && $user->staff->adminStaff) {
                return $next($request);
            }
        }

        abort(403, 'You do not have permission to access this page.');
    }
}
