<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AllowLoginFromCertainIP
{
    public function handle(Request $request, Closure $next)
    {
        $allowedIps = [
            '36.91.123.45', // Ganti dengan IP tempat penelitian atau IP kantor
        ];

        $userIp = $request->ip();

        // ✅ Jika sebelumnya sudah lolos via access_token, izinkan terus
        if ($request->session()->get('ip_bypass_allowed')) {
            return $next($request);
        }

        // ✅ Kalau ada access_token yang valid, set session bypass
        if ($request->has('access_token') && $request->get('access_token') === 'sidang2025') {
            $request->session()->put('ip_bypass_allowed', true);
            return $next($request);
        }

        // ✅ Kalau IP cocok, izinkan
        foreach ($allowedIps as $allowed) {
            if ($userIp === $allowed) {
                return $next($request);
            }
        }

        // ❌ IP tidak cocok dan tidak ada token
        abort(403, 'Akses ditolak dari IP: ' . $userIp);
    }
}
