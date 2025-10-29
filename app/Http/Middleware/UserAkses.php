<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class UserAkses
{
    public function handle(Request $request, Closure $next, $role): Response
    {
        // Check if user is authenticated
        if (!auth()->check()) {
            return redirect('/')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Check if user has the required role
        if (auth()->user()->role === $role) {
            return $next($request);
        }

        // Redirect to appropriate dashboard based on actual role
        $userRole = auth()->user()->role;
        return redirect("/admin/{$userRole}")
            ->with('error', 'Anda tidak memiliki akses ke halaman tersebut.');
    }
}
