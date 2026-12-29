<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // If the user is not logged in, or their role doesn't match the required role...
        if (!$request->user() || $request->user()->role !== $role) {
            abort(403, 'Unauthorized access. Access denied!!!!!!!!!!!!.');
        }

        return $next($request);
    }
}