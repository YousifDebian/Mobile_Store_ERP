<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Rbac
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $hasAccess = false;  // Initialize variable

        if (Auth::check()) {
            $role = Auth::user()->role;
            $hasAccess = in_array($role, ['$role', '$roles']);  // Compare against actual values
        }

        if (!$hasAccess) {
            abort(403, 'Unauthorized action.');
        }
        // Has Access
        return $next($request);

    }
}
