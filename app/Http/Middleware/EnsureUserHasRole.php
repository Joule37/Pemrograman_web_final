<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $user = $request->user('api');

        if (!$user || $user->role !== $role) {
            return response()->json([
                'message' => 'Forbidden. Role ' . $role . ' diperlukan untuk mengakses fitur ini.',
            ], 403);
        }

        return $next($request);
    }
}
