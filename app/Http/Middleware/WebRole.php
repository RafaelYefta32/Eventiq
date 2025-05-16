<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class WebRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $user = session('jwt_user');

        if ($user && in_array($user['role'], $roles) && $user['status'] === 'Active') {
            return $next($request);
        }

        abort(403, 'You cannot visit the page.');
    }
}
