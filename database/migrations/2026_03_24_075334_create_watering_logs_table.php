<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('watering_logs', function (Blueprint $table) {
        $table->id();
        $table->string('device_id');
        $table->integer('sensor_value');
        $table->float('moisture_percent');
        $table->enum('status', ['mulai', 'selesai']);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('watering_logs');
    }
};
