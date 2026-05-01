<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration: Tambah kolom data cuaca ke tabel sensor_logs
 *
 * Jalankan dengan: php artisan migrate
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sensor_logs', function (Blueprint $table) {
            // Probabilitas hujan dari Tomorrow.io (0-100%)
            $table->unsignedTinyInteger('rain_probability')
                  ->default(0)
                  ->after('moisture_percent')
                  ->comment('Peluang hujan dari Tomorrow.io (0-100%)');

            // Intensitas hujan prediksi (mm/jam)
            $table->decimal('rain_intensity_mm', 5, 2)
                  ->default(0.00)
                  ->after('rain_probability')
                  ->comment('Intensitas hujan prediksi dari Tomorrow.io (mm/jam)');
        });

        /**
         * Jika tabel settings belum punya batas_intensitas_mm,
         * tambahkan nilai default-nya di sini supaya tidak perlu
         * input manual pertama kali.
         *
         * Uncomment jika pakai model Setting dengan tabel key-value:
         */
        // \App\Models\Setting::simpan('batas_intensitas_mm', 2.0);
    }

    public function down(): void
    {
        Schema::table('sensor_logs', function (Blueprint $table) {
            $table->dropColumn(['rain_probability', 'rain_intensity_mm']);
        });
    }
};