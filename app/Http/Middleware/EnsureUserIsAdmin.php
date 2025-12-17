<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Enums\UserRole;

class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        // Cek apakah Role user adalah ADMIN
        if ($request->user()->role !== UserRole::ADMIN) {
            abort(404, 'NOT FOUND');
        }

        return $next($request);
    }
}