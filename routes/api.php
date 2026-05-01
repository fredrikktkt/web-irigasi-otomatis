<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\SensorController;
use App\Http\Controllers\Api\SettingController;
use App\Services\WeatherService;

// ══════════════════════════════════════════════
//   Endpoint untuk ESP32
// ══════════════════════════════════════════════
Route::post('/sensor',  [SensorController::class, 'terimaSensor']);
Route::get('/command',  [SensorController::class, 'ambilPerintah']);

// ══════════════════════════════════════════════
//   Endpoint untuk dashboard web
// ══════════════════════════════════════════════
Route::post('/pump/toggle',       [SensorController::class, 'kontrolPompa']);
Route::get('/dashboard/sensor',   [SensorController::class, 'dataDashboard']);

// ══════════════════════════════════════════════
//   Endpoint cuaca — pakai WeatherService
//   agar cache & logika tidak duplikat
//
//   GET /api/cuaca
//   Response: raw JSON dari Tomorrow.io (cached 15 menit)
// ══════════════════════════════════════════════
Route::get('/cuaca', function (WeatherService $weather) {
    try {
        $data = $weather->ambilCuacaRaw();
        return response()->json($data);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
});

// ══════════════════════════════════════════════
//   Endpoint settings dashboard
// ══════════════════════════════════════════════
Route::get('/settings',  [SettingController::class, 'ambil']);
Route::post('/settings', [SettingController::class, 'simpan']);