<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckRole
{
    public function handle(Request $request, Closure $next, string $role)
    {
        if (!auth()->check()) {
            return redirect('/login');
        }

        if (auth()->user()->role !== $role) {
            // Kalau bukan role yang sesuai, redirect ke dashboard
            return redirect('/dashboard')->with('error', 'Anda tidak punya akses ke halaman ini');
        }

        return $next($request);
    }
}