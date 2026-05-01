<?php
namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

/**
 * WeatherService
 *
 * Sentralisasi logika fetch cuaca dari Tomorrow.io.
 * Dipakai oleh:
 *   - SensorController (saat ESP32 POST sensor)
 *   - EvaluasiCuaca command (scheduler 15 menit)
 *   - Endpoint GET /api/cuaca (dashboard)
 *
 * Konfigurasi di .env:
 *   TOMORROW_API_KEY=isi_api_key_kamu
 *   TOMORROW_LAT=1.265579
 *   TOMORROW_LON=124.888192
 */
class WeatherService
{
    const CACHE_KEY     = 'cuaca_tomorrow_forecast_baru';
    const CACHE_TTL_SEC = 900; // 15 menit

    /**
     * Ambil data cuaca lengkap (raw JSON dari Tomorrow.io).
     * Dipakai oleh endpoint GET /api/cuaca.
     */
    public function ambilCuacaRaw(): array
    {
        return Cache::remember(self::CACHE_KEY, self::CACHE_TTL_SEC, function () {
            return $this->fetchDariTomorrow();
        });
    }

    /**
     * Ambil data cuaca yang sudah diparsing untuk logika irigasi.
     * Dipakai oleh SensorController dan EvaluasiCuaca command.
     *
     * @return array ['prob' => int, 'intensitas' => float, 'valid' => bool]
     */
    public function ambilCuaca(): array
    {
        try {
            $raw    = $this->ambilCuacaRaw();
            $values = $raw['timelines']['hourly'][0]['values'] ?? null;

            if ($values) {
                return [
                    'prob'       => (int)   ($values['precipitationProbability'] ?? 0),
                    'intensitas' => (float) ($values['rainIntensity']            ?? 0.0),
                    'valid'      => true,
                    'diambil_at' => now()->toISOString(),
                ];
            }
        } catch (\Exception $e) {
            Log::error('[WeatherService] ambilCuaca error: ' . $e->getMessage());
        }

        return $this->defaultCuaca();
    }

    /**
     * Paksa fetch ulang dari Tomorrow.io (bypass cache).
     * Dipanggil oleh EvaluasiCuaca scheduler agar selalu pakai data terbaru.
     */
    public function refreshCuaca(): array
    {
        Cache::forget(self::CACHE_KEY);
        return $this->ambilCuaca();
    }

    /**
     * Fetch langsung ke Tomorrow.io API.
     */
    public function fetchDariTomorrow(): array
    {
        $apiKey = env('TOMORROW_API_KEY', '');
        $lat    = env('TOMORROW_LAT',     '1.265579');
        $lon    = env('TOMORROW_LON',     '124.888192');
        $lokasi = "{$lat},{$lon}";

        if (empty($apiKey)) {
            throw new \Exception('TOMORROW_API_KEY belum diisi di .env');
        }

        $response = Http::timeout(10)->get('https://api.tomorrow.io/v4/weather/forecast', [
            'location' => $lokasi,
            'apikey'   => $apiKey,
            'units'    => 'metric',
        ]);

        if ($response->successful()) {
            Log::info('[WeatherService] Fetch OK dari Tomorrow.io');
            return $response->json();
        }

        throw new \Exception('Gagal fetch Tomorrow.io: ' . $response->body());
    }

    /**
     * Nilai default jika fetch gagal.
     * valid = false → sistem tidak akan menjeda pompa.
     */
    private function defaultCuaca(): array
    {
        return [
            'prob'       => 0,
            'intensitas' => 0.0,
            'valid'      => false,
            'diambil_at' => null,
        ];
    }
}