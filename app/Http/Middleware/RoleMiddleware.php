<?php

// app/Http/Middleware/RoleMiddleware.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!$request->user()) {
            abort(403, 'Unauthorized Action.');
        }

        // Split roles by pipe character for multi-role routes
        $roles = explode('|', $role);

        if (!$request->user()->hasAnyRole($roles)) {
            abort(403, 'Unauthorized Action.');
        }

        return $next($request);
    }
}