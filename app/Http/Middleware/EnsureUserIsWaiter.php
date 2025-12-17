<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Enums\UserRole;

class EnsureUserIsWaiter
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $allowedRoles = [UserRole::WAITER, UserRole::ADMIN];

        if (! $user || ! in_array($user->role, $allowedRoles)) {
            abort(404, 'NOT FOUND');
        }

        return $next($request);
    }
}