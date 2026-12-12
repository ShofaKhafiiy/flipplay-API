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
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {

        $user = auth("api")->user();

        if (! $user) {
            return response()->Json([
                'message' => "unauthenticated.",

            ], 401);
        }
        if (! in_array($user->role, $roles, true)) {
            return response()->Json([
                'message' => 'Forbidden. Anda tidak memiliki akses ke fitur ini.',
            ], 403);
        }
        return $next($request);
    }
}
