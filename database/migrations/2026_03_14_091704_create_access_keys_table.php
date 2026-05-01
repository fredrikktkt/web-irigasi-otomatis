<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('access_keys', function (Blueprint $table) {
            $table->id();
            $table->string('key_code')->unique(); // Kode unik seperti AQUA-XXXX-XXXX
            $table->string('label'); // Nama pemilik (misal: Super Admin)
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('access_keys');
    }
};