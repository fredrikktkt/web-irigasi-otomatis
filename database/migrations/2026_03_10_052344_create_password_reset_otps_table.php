<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('password_reset_otps', function (Blueprint $table) {
            $table->id();
            $table->string('email')->index();
            $table->string('otp', 6);                    // kode OTP 6 digit
            $table->string('token')->unique();            // token untuk link
            $table->boolean('otp_used')->default(false);  // sudah dipakai?
            $table->boolean('link_used')->default(false); // link sudah dipakai?
            $table->integer('percobaan')->default(0);     // hitung salah OTP
            $table->timestamp('expires_at');              // kapan kadaluarsa
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('password_reset_otps');
    }
};