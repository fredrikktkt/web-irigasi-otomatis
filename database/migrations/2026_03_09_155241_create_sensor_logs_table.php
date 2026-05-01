<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('sensor_logs', function (Blueprint $table) {
            $table->id();                          // kolom id otomatis
            $table->string('device_id');           // nama perangkat ESP32
            $table->integer('sensor_value');       // nilai mentah dari sensor
            $table->float('moisture_percent');     // persentase kelembaban
            $table->timestamps();                  // created_at & updated_at otomatis
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sensor_logs');
    }
};