<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AccessKey;
use Illuminate\Support\Str;

class AdminKeyController extends Controller
{
    // ==========================================
    // 1. SISTEM LOGIN RAHASIA
    // ==========================================
    public function showLogin()
    {
        // Jika sudah login admin, langsung masuk ke halaman keys
        if (session('is_super_admin')) {
            return redirect()->route('admin.keys.index');
        }
        return view('admin.login');
    }

    public function processLogin(Request $request)
    {
        // Ambil data dari form
        $user = $request->username;
        $pass = $request->password;

        // Cocokkan dengan data di file .env server
        $validUser = env('ADMIN_SECRET_USER', 'admin');
        $validPass = env('ADMIN_SECRET_PASS', 'admin123');

        if ($user === $validUser && $pass === $validPass) {
            // Beri cap "Super Admin" di sesi browser ini
            session(['is_super_admin' => true]);
            return redirect()->route('admin.keys.index');
        }

        return back()->with('error', 'Akses Ditolak! Identitas tidak dikenali.');
    }

    public function logout()
    {
        session()->forget('is_super_admin');
        return redirect()->route('admin.secret.login');
    }


    // ==========================================
    // 2. SISTEM MANAJEMEN KEY (PABRIK KUNCI)
    // ==========================================
    
    // Pengecekan Keamanan Berlapis
    private function checkAdmin()
    {
        if (!session('is_super_admin')) {
            abort(403, 'AKSES ILEGAL: Anda bukan Administrator!');
        }
    }

    public function index()
    {
        $this->checkAdmin();
        $keys = AccessKey::latest()->get();
        return view('admin.keys.index', compact('keys'));
    }

public function store(Request $request) {
    $request->validate([
        'label' => 'required|string|max:255'
    ]);

    // 1. Buat 8 karakter acak (huruf dan angka), lalu jadikan huruf besar
    $randomString = strtoupper(Str::random(8));
    
    // 2. Format menjadi AQUA-XXXX-XXXX (ambil 4 karakter pertama, lalu 4 karakter berikutnya)
    $plainKey = 'AQUA-' . substr($randomString, 0, 4) . '-' . substr($randomString, 4, 4);

    // 3. Simpan versi HASH ke database
    AccessKey::create([
        'label'    => $request->label,
        'key_code' => hash('sha256', $plainKey), 
    ]);

    // 4. Tampilkan key murni di layar (Show Once)
    return redirect()->route('admin.keys.index')
        ->with('success', 'Key berhasil di-generate!')
        ->with('new_key', $plainKey); 
}

    public function destroy($id)
    {
        $this->checkAdmin();
        AccessKey::findOrFail($id)->delete();
        return back()->with('success', 'Access Key berhasil dicabut!');
    }
}