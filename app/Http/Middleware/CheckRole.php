<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $method = 'is' . ucfirst($role);
        if (!auth()->check() || !auth()->user()->$method()) {
            abort(403, 'Unauthorized');
        }

        if ($role === 'guru' && !auth()->user()->isVerified()) {
            abort(403, 'Teacher not verified');
        }

        return $next($request);
    }
}
