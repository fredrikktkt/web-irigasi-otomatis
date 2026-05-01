<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SensorLog;
use App\Models\PumpCommand;
use App\Models\WateringLog;
use Illuminate\Http\Request;
use App\Models\Setting;
use App\Models\AccessKey;
use App\Services\WeatherService;

class SensorController extends Controller
{
    protected WeatherService $weather;

    public function __construct(WeatherService $weather)
    {
        $this->weather = $weather;
    }

    /**
     * ESP32 kirim data sensor ke sini
     * Method: POST /api/sensor
     *
     * Body JSON dari ESP32:
     * {
     *   "device_id":    "ESP32-KEBUN-01",
     *   "sensor_value": 2100,
     *   "pump_on":      false
     * }
     */
    public function terimaSensor(Request $request)
    {
        // ── Validasi Token ──
        $tokenMasuk = $request->header('X-API-Token');
        if (!$tokenMasuk) {
            return response()->json(['pesan' => 'Token tidak ditemukan!'], 401);
        }
        $tokenHash = hash('sha256', $tokenMasuk);
        $validKey  = AccessKey::where('key_code', $tokenHash)->first();
        if (!$validKey) {
            return response()->json(['pesan' => 'Token tidak valid atau sudah dicabut!'], 401);
        }

        // ── Validasi Input ──
        $validated = $request->validate([
            'device_id'    => 'required|string|max:50',
            'sensor_value' => 'required|numeric|min:0|max:5000',
            'pump_on'      => 'nullable|boolean',
        ]);

        $nilaiSensor = $validated['sensor_value'];

        // ── 1. Ambil threshold dari Setting database ──
        $batasKering     = (int)   Setting::ambil('batas_kering',        2800);
        $batasBasah      = (int)   Setting::ambil('batas_basah',         1500);
        $batasHujan      = (int)   Setting::ambil('batas_hujan',         70);
        $batasIntensitas = (float) Setting::ambil('batas_intensitas_mm', 2.0);

        // ── 2. Ambil data cuaca dari WeatherService (cache 15 menit) ──
        // Menggunakan cache yang sama dengan endpoint GET /api/cuaca
        $cuaca           = $this->weather->ambilCuaca();
        $rainProbability = $cuaca['prob'];
        $rainIntensityMm = $cuaca['intensitas'];
        $cuacaValid      = $cuaca['valid'];

        // ── 3. Hitung persentase kelembaban ──
        $persentase = 100 - (($nilaiSensor - $batasBasah) / ($batasKering - $batasBasah) * 100);
        $persentase = max(0, min(100, round($persentase)));

        // ── 4. Simpan log sensor ──
        SensorLog::create([
            'device_id'         => $validated['device_id'],
            'sensor_value'      => $nilaiSensor,
            'moisture_percent'  => $persentase,
            'rain_probability'  => $rainProbability,
            'rain_intensity_mm' => $rainIntensityMm,
        ]);

        // ── 5. Ambil/buat perintah pompa ──
        $perintah = PumpCommand::firstOrCreate(
            ['device_id' => $validated['device_id']],
            ['pump_on' => false, 'mode' => 'auto', 'rain_pause' => false]
        );

        // ══════════════════════════════════════════════════
        //   OTAK UTAMA: LOGIKA AUTO IRIGASI CERDAS
        //
        //   Prioritas keputusan:
        //   1. Cek cuaca (Tomorrow.io via WeatherService)
        //      → Hujan signifikan : rain_pause = true, pompa mati
        //      → Cuaca aman       : rain_pause = false
        //   2. Cek sensor tanah
        //      → Kering (> batas_kering) : pompa nyala
        //      → Basah  (≤ batas_basah)  : pompa mati
        //      → Di antara keduanya      : biarkan kondisi saat ini
        // ══════════════════════════════════════════════════
        if ($perintah->mode === 'auto') {

            $hujanCukup = $cuacaValid
                       && ($rainProbability >= $batasHujan)
                       && ($rainIntensityMm == 0 || $rainIntensityMm >= $batasIntensitas);

            if ($hujanCukup) {
                // Hujan signifikan → jeda pompa
                $perintah->update([
                    'rain_pause' => true,
                    'pump_on'    => false,
                ]);
            } else {
                // Cuaca aman → pastikan rain_pause dimatikan
                if ($perintah->rain_pause) {
                    $perintah->update(['rain_pause' => false]);
                }
                // Keputusan berdasarkan sensor tanah
                if ($nilaiSensor > $batasKering) {
                    $perintah->update(['pump_on' => true]);
                } elseif ($nilaiSensor <= $batasBasah) {
                    $perintah->update(['pump_on' => false]);
                }
            }
        }

        // ── 6. Ambil status pompa final ──
        $pompaNyala = (bool) $perintah->fresh()->pump_on;

        // ── 7. Catat log penyiraman ──
        if ($pompaNyala) {
            $logTerakhir = WateringLog::where('device_id', $validated['device_id'])
                                      ->where('status', 'mulai')
                                      ->latest()->first();
            if (!$logTerakhir) {
                WateringLog::create([
                    'device_id'        => $validated['device_id'],
                    'sensor_value'     => $nilaiSensor,
                    'moisture_percent' => $persentase,
                    'status'           => 'mulai',
                ]);
            }
        } else {
            $logBerjalan = WateringLog::where('device_id', $validated['device_id'])
                                      ->where('status', 'mulai')
                                      ->latest()->first();
            if ($logBerjalan) {
                $logBerjalan->update(['status' => 'selesai']);
            }
        }

        return response()->json([
            'pesan'      => 'Data tersimpan dan dievaluasi!',
            'kelembaban' => $persentase . '%',
            'rain_pause' => (bool) $perintah->fresh()->rain_pause,
            'rain_prob'  => $rainProbability . '%',
        ]);
    }

    /**
     * ESP32 minta perintah pompa
     * Method: GET /api/command?device_id=ESP32-KEBUN-01
     *
     * Response ke ESP32:
     * {
     *   "pump_on":          false,
     *   "mode":             "auto",
     *   "rain_pause":       true,
     *   "rain_probability": 75,
     *   "rain_intensitas":  3.2
     * }
     */
    public function ambilPerintah(Request $request)
    {
        // ── Validasi Token ──
        $tokenMasuk = $request->header('X-API-Token');
        if (!$tokenMasuk) {
            return response()->json(['pesan' => 'Token tidak ditemukan!'], 401);
        }
        $tokenHash = hash('sha256', $tokenMasuk);
        $validKey  = AccessKey::where('key_code', $tokenHash)->first();
        if (!$validKey) {
            return response()->json(['pesan' => 'Token tidak valid atau sudah dicabut!'], 401);
        }

        $perintah = PumpCommand::firstOrCreate(
            ['device_id' => $request->device_id ?? 'ESP32-KEBUN-01'],
            ['pump_on' => false, 'mode' => 'auto', 'rain_pause' => false]
        );

        // Sertakan data cuaca agar ESP32 bisa tampilkan di LCD
        $cuaca = $this->weather->ambilCuaca();

        return response()->json([
            'pump_on'          => (bool) $perintah->pump_on,
            'mode'             => $perintah->mode,
            'rain_pause'       => (bool) $perintah->rain_pause,
            'rain_probability' => $cuaca['prob'],
            'rain_intensitas'  => $cuaca['intensitas'],
        ]);
    }

    /**
     * Dashboard kirim perintah manual
     * Method: POST /api/pump/toggle
     */
    public function kontrolPompa(Request $request)
    {
        $perintah = PumpCommand::firstOrCreate(
            ['device_id' => $request->device_id ?? 'ESP32-KEBUN-01'],
            ['mode' => 'auto', 'rain_pause' => false, 'pump_on' => false]
        );

        $update = [];
        if ($request->has('pump_on'))    $update['pump_on']    = $request->pump_on;
        if ($request->has('mode'))       $update['mode']       = $request->mode;
        if ($request->has('rain_pause')) $update['rain_pause'] = $request->rain_pause;

        if (!empty($update)) {
            $perintah->update($update);
        }

        return response()->json(['pesan' => 'Perintah berhasil dikirim!']);
    }

    /**
     * Data untuk dashboard web
     * Method: GET /api/dashboard/sensor
     */
    public function dataDashboard(Request $request)
    {
        $limit   = $request->limit ?? 5;
        $terbaru = SensorLog::latest()->first();

        $riwayat = WateringLog::latest()->take($limit)->get()->map(function ($r) {
            return [
                'waktu'            => $r->created_at->setTimezone('Asia/Makassar')->format('d M H:i'),
                'device_id'        => $r->device_id,
                'sensor_value'     => $r->sensor_value,
                'moisture_percent' => $r->moisture_percent,
                'status'           => $r->status,
            ];
        });

        $perintah = PumpCommand::where('device_id', 'ESP32-KEBUN-01')->latest()->first();
        $cuaca    = $this->weather->ambilCuaca();

        return response()->json([
            'sensor_value'      => $terbaru->sensor_value     ?? 0,
            'moisture'          => $terbaru->moisture_percent ?? 0,
            'waktu'             => $terbaru?->created_at->toISOString() ?? '--',
            'total_siram'       => WateringLog::where('status', 'selesai')->count(),
            'pump_on'           => (bool) ($perintah->pump_on    ?? false),
            'mode'              => $perintah->mode               ?? 'auto',
            'rain_pause'        => (bool) ($perintah->rain_pause ?? false),
            'rain_probability'  => $cuaca['prob'],
            'rain_intensity_mm' => $cuaca['intensitas'],
            'cuaca_valid'       => $cuaca['valid'],
            'cuaca_diambil_at'  => $cuaca['diambil_at'],
            'riwayat'           => $riwayat,
            'batas_kering'      => (int) Setting::ambil('batas_kering', 2800),
            'batas_basah'       => (int) Setting::ambil('batas_basah',  1500),
            'batas_hujan'       => (int) Setting::ambil('batas_hujan',  70),
        ]);
    }
}