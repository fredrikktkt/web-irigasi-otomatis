<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PasswordResetOtp extends Model
{
    protected $fillable = [
        'email', 'otp', 'token',
        'otp_used', 'link_used',
        'percobaan', 'expires_at',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'otp_used'   => 'boolean',
        'link_used'  => 'boolean',
    ];

    // Cek apakah masih berlaku
public function masihBerlaku(): bool
{
    $expiresAt = \Carbon\Carbon::parse($this->expires_at . ' UTC');
    return \Carbon\Carbon::now('UTC')->lessThan($expiresAt);
}
    // Cek apakah OTP sudah terlalu banyak salah
    public function terkunci(): bool
    {
        return $this->percobaan >= 5;
    }
}