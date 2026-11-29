<?php

namespace App\Http\Controllers;

use App\Models\OfficeSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class LokasiKantorController extends Controller
{
    public function index()
    {
        $kantors = OfficeSetting::withCount('users')->latest()->get();
        return view('admin.lokasi_kantor.index', compact('kantors'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kantor' => 'required|string|max:100',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'radius_meters' => 'required|integer|min:10|max:10000',
        ]);

        OfficeSetting::create($validated);

        return redirect()->route('lokasi-kantor.index')->with('success', 'Lokasi kantor berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama_kantor' => 'required|string|max:100',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'radius_meters' => 'required|integer|min:10|max:10000',
        ]);

        $kantor = OfficeSetting::findOrFail($id);
        $kantor->update($validated);

        return redirect()->route('lokasi-kantor.index')->with('success', 'Lokasi kantor berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $kantor = OfficeSetting::findOrFail($id);
        $kantor->delete();

        return redirect()->route('lokasi-kantor.index')->with('success', 'Lokasi kantor berhasil dihapus!');
    }

    /**
     * Server-side IP geolocation fallback when browser GPS is unavailable on HTTP (.test).
     */
    public function ipLocation()
    {
        $providers = [
            ['url' => 'http://ip-api.com/json/?fields=status,lat,lon,city,regionName', 'lat' => 'lat', 'lng' => 'lon'],
            ['url' => 'https://ipwho.is/', 'lat' => 'latitude', 'lng' => 'longitude'],
        ];

        foreach ($providers as $p) {
            try {
                $res = Http::timeout(5)->get($p['url']);
                if ($res->successful()) {
                    $data = $res->json();
                    if (!empty($data[$p['lat']]) && !empty($data[$p['lng']])) {
                        return response()->json([
                            'success' => true,
                            'latitude' => (float) $data[$p['lat']],
                            'longitude' => (float) $data[$p['lng']],
                            'label' => trim(($data['city'] ?? '') . ' ' . ($data['regionName'] ?? '')),
                        ]);
                    }
                }
            } catch (\Throwable $e) {
                continue;
            }
        }

        return response()->json([
            'success' => false,
            'message' => 'Tidak dapat mendeteksi lokasi otomatis. Silakan klik langsung pada peta.',
        ], 422);
    }
}
