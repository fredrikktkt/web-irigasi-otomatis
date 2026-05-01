<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AccessKey;

class KeyAuthController extends Controller
{
    public function index()
    {
        return view('auth.key-login'); 
    }

public function login(Request $request)
    {
        $keyInput = $request->input('access_key'); 
        
        // Hapus spasi dan pastikan huruf besar
        $keyBersih = strtoupper(str_replace(' ', '', $keyInput));
        $hashedInput = hash('sha256', $keyBersih);

        $validKey = AccessKey::where('key_code', $hashedInput)->first();

        if ($validKey) {
            // HAPUS BARIS dd() YANG ADA DI SINI!

            // Langsung jalankan dua perintah ini:
            session(['is_logged_in' => true, 'user_label' => $validKey->label]);
            return redirect()->route('dashboard');
        }

        // Login Gagal
        return back()->with('error', 'Access Key tidak valid atau tidak ditemukan.');
    }

    public function logout()
    {
        // Hapus session yang benar-benar dibuat saat login
        session()->forget(['is_logged_in', 'user_label']);
        return redirect('/login-key');
    }
}