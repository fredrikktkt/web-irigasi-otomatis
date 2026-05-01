<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekKeyLogin
{
    public function handle(Request $request, Closure $next): Response
    {
        // Jika tidak ada tiket 'is_logged_in' di session, tendang balik ke halaman login!
        if (!session('is_logged_in')) {
            return redirect('/login-key')->with('error', 'Akses Ditolak! Silakan masukkan Access Key.');
        }

        // Jika ada, persilakan masuk
        return $next($request);
    }
}