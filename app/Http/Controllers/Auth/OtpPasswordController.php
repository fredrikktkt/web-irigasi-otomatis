<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\PasswordResetOtp;
use App\Models\User;
use App\Mail\OtpResetMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class OtpPasswordController extends Controller
{
    // ── TAMPILKAN HALAMAN LUPA PASSWORD ──
    public function tampilForm()
    {
        return view('auth.forgot-password');
    }

    // ── KIRIM OTP + LINK KE EMAIL ──
    public function kirimOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ], [
            'email.exists' => 'Email tidak ditemukan di sistem kami.',
        ]);

        // Rate limiting: max 3 request per jam per email
        $kunci = 'reset-password:' . $request->email;
        if (RateLimiter::tooManyAttempts($kunci, 3)) {
            $detik = RateLimiter::availableIn($kunci);
            $menit = ceil($detik / 60);
            return back()->withErrors([
                'email' => "Terlalu banyak percobaan. Coba lagi dalam {$menit} menit."
            ]);
        }
        RateLimiter::hit($kunci, 3600); // 1 jam

        // Hapus OTP lama jika ada
        PasswordResetOtp::where('email', $request->email)->delete();

        // Buat OTP 6 digit dan token unik
        $otp   = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $token = Str::random(64);

        // Simpan ke database, berlaku 15 menit
        PasswordResetOtp::create([
            'email'      => $request->email,
            'otp'        => $otp,
            'token'      => $token,
            'expires_at' => \Carbon\Carbon::now('UTC')->addMinutes(15)->toDateTimeString(),
        ]);

        // Kirim email
        Mail::to($request->email)->send(new OtpResetMail($otp, $token, $request->email));

        // Redirect ke halaman verifikasi OTP
        return redirect()->route('password.otp.form', [
            'email' => encrypt($request->email)
        ])->with('success', 'Email berhasil dikirim! Cek inbox atau spam kamu.');
    }

    // ── TAMPILKAN HALAMAN INPUT OTP ──
    public function tampilOtpForm(Request $request)
    {
        try {
            $email = decrypt($request->email);
        } catch (\Exception $e) {
            return redirect()->route('password.request')
                ->withErrors(['email' => 'Link tidak valid.']);
        }

        return view('auth.otp-verify', compact('email'));
    }

    // ── VERIFIKASI OTP YANG DIKETIK USER ──
    public function verifikasiOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp'   => 'required|digits:6',
        ]);

        $data = PasswordResetOtp::where('email', $request->email)
                                ->where('otp_used', false)
                                ->latest()
                                ->first();

        // Cek apakah OTP ada
        if (!$data) {
            return back()->withErrors(['otp' => 'Kode OTP tidak ditemukan. Minta ulang kode baru.']);
        }

        // Cek apakah sudah kadaluarsa
        if (!$data->masihBerlaku()) {
            return back()->withErrors(['otp' => 'Kode OTP sudah kadaluarsa. Minta ulang kode baru.']);
        }

        // Cek apakah sudah terkunci (terlalu banyak salah)
        if ($data->terkunci()) {
            return back()->withErrors(['otp' => 'Terlalu banyak percobaan salah. Minta ulang kode baru.']);
        }

        // Cek apakah OTP cocok
        if ($data->otp !== $request->otp) {
            $data->increment('percobaan');
            $sisa = 5 - $data->percobaan;
            return back()->withErrors([
                'otp' => "Kode OTP salah. Sisa percobaan: {$sisa} kali."
            ]);
        }

        // OTP benar! Tandai sudah dipakai
        $data->update(['otp_used' => true]);

        // Redirect ke halaman buat password baru dengan token
        return redirect()->route('password.reset', [
            'token' => $data->token,
            'email' => $request->email,
        ]);
    }

    // ── AKSES VIA LINK (dari email) ──
    public function aksesViaLink(Request $request, $token)
    {
        $data = PasswordResetOtp::where('token', $token)
                                ->where('link_used', false)
                                ->first();

        // Cek token valid
        if (!$data) {
            return redirect()->route('password.request')
                ->withErrors(['email' => 'Link tidak valid atau sudah digunakan.']);
        }

        // Cek kadaluarsa
        if (!$data->masihBerlaku()) {
            return redirect()->route('password.request')
                ->withErrors(['email' => 'Link sudah kadaluarsa. Minta link baru.']);
        }

        // Tandai link sudah dipakai (single use)
        $data->update(['link_used' => true, 'otp_used' => true]);

        // Langsung ke halaman reset password
        return redirect()->route('password.reset', [
            'token' => $token,
            'email' => $data->email,
        ]);
    }

    // ── TAMPILKAN FORM BUAT PASSWORD BARU ──
    public function tampilReset(Request $request)
    {
        $token = $request->token;
        $email = $request->email;

        // Validasi token
        $data = PasswordResetOtp::where('token', $token)
                                ->where('email', $email)
                                ->first();

        if (!$data) {
            return redirect()->route('password.request')
                ->withErrors(['email' => 'Token tidak valid.']);
        }

        return view('auth.reset-password', compact('token', 'email'));
    }

    // ── SIMPAN PASSWORD BARU ──
   public function simpanPassword(Request $request)
{
    $request->validate([
        'token'    => 'required',
        'email'    => 'required|email',
        'password' => 'required|min:8|confirmed',
    ], [
        'password.min'       => 'Password minimal 8 karakter.',
        'password.confirmed' => 'Konfirmasi password tidak cocok.',
    ]);

    // Cari token tanpa cek expires_at dulu
    $data = PasswordResetOtp::where('token', $request->token)
                            ->where('email', $request->email)
                            ->first();

    // Debug — hapus setelah beres
    Log::info('Reset password attempt', [
        'token'      => $request->token,
        'email'      => $request->email,
        'data_found' => $data ? 'yes' : 'no',
        'expires_at' => $data?->expires_at,
        'now_utc'    => \Carbon\Carbon::now('UTC')->toDateTimeString(),
        'masih_berlaku' => $data ? ($data->masihBerlaku() ? 'yes' : 'no') : 'no data',
    ]);

    if (!$data) {
        return back()->withErrors(['password' => 'Token tidak ditemukan.']);
    }

    if (!$data->masihBerlaku()) {
        return back()->withErrors(['password' => 
            'Token kadaluarsa. expires_at: '.$data->expires_at.
            ' | now: '.\Carbon\Carbon::now('UTC')->toDateTimeString()
        ]);
    }

    // Update password
    $user = User::where('email', $request->email)->first();
    if (!$user) {
        return back()->withErrors(['password' => 'User tidak ditemukan.']);
    }

    $user->update([
        'password' => Hash::make($request->password)
    ]);

    // Hapus semua OTP untuk email ini
    PasswordResetOtp::where('email', $request->email)->delete();

    return redirect()->route('login')
        ->with('success', '✅ Password berhasil diubah! Silakan login.');
}
}