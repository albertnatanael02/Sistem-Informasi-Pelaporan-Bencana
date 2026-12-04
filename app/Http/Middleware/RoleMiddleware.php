<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role)
    {
        if (! Session::has('role') || Session::get('role') !== $role) {
            // Redirect to login if not logged in or role mismatches
            return redirect()->route('login')->with('login_error', 'Akses ditolak. Perlu login sesuai peran.');
        }

        return $next($request);
    }
}
