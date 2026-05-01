<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    /**
     * Ambil semua setting
     * Method: GET /api/settings
     */
    public function ambil()
    {
        return response()->json([
            // ── Setting sensor ──
            'batas_kering'        => (int)   Setting::ambil('batas_kering',        2800),
            'batas_basah'         => (int)   Setting::ambil('batas_basah',         1500),
            // ── Setting cuaca ──
            // batas_hujan: pompa dijeda jika probabilitas hujan >= nilai ini (%)
            'batas_hujan'         => (int)   Setting::ambil('batas_hujan',         70),
            // batas_intensitas_mm: hujan < nilai ini dianggap tidak cukup (mm/jam)
            'batas_intensitas_mm' => (float) Setting::ambil('batas_intensitas_mm', 2.0),
        ]);
    }

    /**
     * Simpan setting dari dashboard
     * Method: POST /api/settings
     */
    public function simpan(Request $request)
    {
        $request->validate([
            'batas_kering'        => 'required|numeric|min:0|max:4095',
            'batas_basah'         => 'required|numeric|min:0|max:4095',
            'batas_hujan'         => 'required|numeric|min:0|max:100',
            'batas_intensitas_mm' => 'nullable|numeric|min:0|max:50',
        ]);

        Setting::simpan('batas_kering',        $request->batas_kering);
        Setting::simpan('batas_basah',         $request->batas_basah);
        Setting::simpan('batas_hujan',         $request->batas_hujan);
        Setting::simpan('batas_intensitas_mm', $request->batas_intensitas_mm ?? 2.0);

        return response()->json(['pesan' => 'Pengaturan berhasil disimpan!']);
    }
}