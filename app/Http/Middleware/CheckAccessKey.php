<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\AccessKey;

class CheckAccessKey
{
    public function handle(Request $request, Closure $next)
    {
        // 1. Cek apakah ada session 'access_key'
        if (!session()->has('access_key')) {
            return redirect('/login-key');
        }

        // 2. Cek apakah key tersebut MASIH ADA di database
        // Jika admin menghapus key ini, user otomatis akan ter-kick!
        $isValid = AccessKey::where('key_code', session('access_key'))->exists();
        
        if (!$isValid) {
            session()->forget('access_key');
            return redirect('/login-key')->withErrors(['key_code' => 'Akses telah dicabut oleh Admin!']);
        }

        return $next($request);
    }
}