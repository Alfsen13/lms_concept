<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!auth()->check()) {
            return redirect('login');
        }

        $user = auth()->user();

        // Parse multiple roles separated by pipes
        $roles = explode('|', $role);
        
        foreach ($roles as $r) {
            if ($user->role === trim($r)) {
                // Check if verified for guru role
                if (trim($r) === 'guru' && !$user->verified) {
                    abort(403, 'Your account has not been verified by an operator.');
                }
                return $next($request);
            }
        }

        abort(403, 'Unauthorized access to this resource.');
    }
}
