<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class LogoutIfAuthenticatedOnPublic
{
    public function handle($request, Closure $next)
    {
        // Jika user sedang login
        if (Auth::check()) {
            Auth::logout(); // paksa logout
            $request->session()->invalidate(); // hapus session
            $request->session()->regenerateToken(); // regen token CSRF
        }

        return $next($request);
    }
}
