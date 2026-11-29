<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class WilayahController extends Controller
{
    private const MIRRORS = [
        'https://emsifa.github.io/api-wilayah-indonesia/api',
        'https://www.emsifa.com/api-wilayah-indonesia/api',
    ];

    public function getProvinsi()
    {
        return response()->json(self::fetchCached('provinces'));
    }

    public function getKota($provinsiId)
    {
        return $this->fetchWilayah('regencies', $provinsiId);
    }

    public function getKecamatan($kotaId)
    {
        return $this->fetchWilayah('districts', $kotaId);
    }

    public function getKelurahan($kecamatanId)
    {
        return $this->fetchWilayah('villages', $kecamatanId);
    }

    private function fetchWilayah(string $endpoint, $id)
    {
        if (!preg_match('/^\d{1,13}$/', (string) $id)) {
            return response()->json([]);
        }

        return response()->json(self::fetchCached($endpoint, (string) $id));
    }

    /**
     * Fetch wilayah data with 7-day cache and automatic mirror fallback.
     */
    public static function fetchCached(string $endpoint, ?string $id = null): array
    {
        $path = $id !== null ? "{$endpoint}/{$id}.json" : "{$endpoint}.json";
        $cacheKey = 'wilayah_' . str_replace(['/', '.'], '_', $path);

        $cached = Cache::get($cacheKey);
        if (is_array($cached) && count($cached) > 0) {
            return $cached;
        }

        foreach (self::MIRRORS as $baseUrl) {
            try {
                $response = Http::timeout(8)->retry(2, 200)->get("{$baseUrl}/{$path}");
                if ($response->successful()) {
                    $data = $response->json();
                    if (is_array($data) && count($data) > 0) {
                        Cache::put($cacheKey, $data, now()->addDays(7));
                        return $data;
                    }
                }
            } catch (\Throwable $e) {
                continue;
            }
        }

        return [];
    }
}
