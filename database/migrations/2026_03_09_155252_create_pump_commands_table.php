<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pump_commands', function (Blueprint $table) {
            $table->id();
            $table->string('device_id');                          // nama perangkat
            $table->boolean('pump_on')->default(false);           // pompa nyala/mati
            $table->enum('mode', ['auto', 'manual'])
                  ->default('auto');                              // mode otomatis/manual
            $table->boolean('rain_pause')->default(false);        // jeda karena hujan
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pump_commands');
    }
};