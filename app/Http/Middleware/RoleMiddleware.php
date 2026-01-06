<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle($request, Closure $next, string $role)
    {
        // Belum login → ke login
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Login tapi role salah → 403 (JANGAN redirect)
        if (Auth::user()->role !== $role) {
            abort(403, 'Anda tidak memiliki akses.');
        }

        return $next($request);
    }
}
