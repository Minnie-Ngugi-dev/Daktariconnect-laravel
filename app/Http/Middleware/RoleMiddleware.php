<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    /**
     * FIX: Support pipe-separated multi-role e.g. role:patient|hospital_admin
     */
    public function handle(Request $request, Closure $next, string ...$roles): mixed
    {
        if (!$request->user()) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        // Support multiple roles passed as pipe-separated or multiple args
        $allowedRoles = collect($roles)
            ->flatMap(fn($r) => explode('|', $r))
            ->map(fn($r) => trim($r))
            ->filter()
            ->toArray();

        if (!in_array($request->user()->role, $allowedRoles, true)) {
            return response()->json([
                'message' => 'Forbidden. Required role(s): ' . implode(' or ', $allowedRoles),
            ], 403);
        }

        return $next($request);
    }
}