<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\PumpCommand;
use App\Models\Setting;
use App\Services\WeatherService;
use Illuminate\Support\Facades\Log;

class EvaluasiCuaca extends Command
{
    protected $signature   = 'cuaca:evaluasi';
    protected $description = 'Evaluasi cuaca dari Tomorrow.io dan update rain_pause semua device';

    protected WeatherService $weather;

    public function __construct(WeatherService $weather)
    {
        parent::__construct();
        $this->weather = $weather;
    }

    public function handle(): int
    {
        $this->info('[EvaluasiCuaca] Mulai evaluasi...');

        // 1. Paksa refresh cache cuaca dari Tomorrow.io
        $cuaca = $this->weather->refreshCuaca();

        $prob       = $cuaca['prob'];
        $intensitas = $cuaca['intensitas'];
        $valid      = $cuaca['valid'];

        $this->info("[EvaluasiCuaca] Prob: {$prob}% | Intensitas: {$intensitas} mm/jam | Valid: " . ($valid ? 'YA' : 'TIDAK'));

        // 2. Ambil threshold dari Setting database
        $batasHujan      = (int)   Setting::ambil('batas_hujan',         70);
        $batasIntensitas = (float) Setting::ambil('batas_intensitas_mm', 2.0);

        // 3. Tentukan apakah hujan cukup signifikan
        $hujanCukup = $valid
                   && ($prob >= $batasHujan)
                   && ($intensitas == 0 || $intensitas >= $batasIntensitas);

        $this->info('[EvaluasiCuaca] Hujan signifikan: ' . ($hujanCukup ? 'YA' : 'TIDAK'));

        // 4. Update semua device mode AUTO
        // Gunakan Eloquent query builder langsung agar ->update() tersedia
        if ($hujanCukup) {
            // Aktifkan rain_pause untuk device yang belum aktif
            $jumlah = PumpCommand::where('mode', 'auto')
                                 ->where('rain_pause', false)
                                 ->update([
                                     'rain_pause' => true,
                                     'pump_on'    => false,
                                 ]);

            if ($jumlah > 0) {
                $this->info("[EvaluasiCuaca] {$jumlah} device → rain_pause AKTIF (hujan {$prob}%)");
                Log::info("[EvaluasiCuaca] rain_pause diaktifkan untuk {$jumlah} device. Prob: {$prob}%");
            } else {
                $this->info('[EvaluasiCuaca] Semua device sudah dalam kondisi rain_pause aktif.');
            }

        } else {
            // Matikan rain_pause untuk device yang masih aktif
            $jumlah = PumpCommand::where('mode', 'auto')
                                 ->where('rain_pause', true)
                                 ->update(['rain_pause' => false]);

            if ($jumlah > 0) {
                $this->info("[EvaluasiCuaca] {$jumlah} device → rain_pause DIMATIKAN (cuaca cerah, prob {$prob}%)");
                Log::info("[EvaluasiCuaca] rain_pause dimatikan untuk {$jumlah} device. Prob: {$prob}%");
            } else {
                $this->info('[EvaluasiCuaca] Semua device sudah dalam kondisi normal (rain_pause tidak aktif).');
            }
        }

        $this->info('[EvaluasiCuaca] Selesai.');
        return 0; // 0 = sukses
    }
}