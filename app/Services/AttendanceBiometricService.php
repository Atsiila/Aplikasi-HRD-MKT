<?php

namespace App\Services;

use App\Models\AttendanceRule;
use App\Models\OfficeSetting;
use App\Models\Penggajian;
use App\Models\User;
use Illuminate\Support\Carbon;

class AttendanceBiometricService
{
    /**
     * Verify a submitted 128-d face descriptor against a user's stored descriptor.
     */
    public function verifyFaceDescriptor(User $user, string $submittedJson, float $threshold = 0.55): array
    {
        if (empty($user->face_descriptor)) {
            return [
                'valid' => false,
                'distance' => null,
                'message' => "Wajah untuk {$user->nama_pegawai} belum terdaftar. Silakan lakukan Registrasi Wajah terlebih dahulu.",
            ];
        }

        $stored = json_decode($user->face_descriptor, true);
        $submitted = json_decode($submittedJson, true);

        if (!is_array($stored) || !is_array($submitted) || count($stored) !== 128 || count($submitted) !== 128) {
            return [
                'valid' => false,
                'distance' => null,
                'message' => 'Format data wajah tidak valid.',
            ];
        }

        $sumSq = 0.0;
        for ($i = 0; $i < 128; $i++) {
            $diff = (float) $stored[$i] - (float) $submitted[$i];
            $sumSq += $diff * $diff;
        }
        $distance = sqrt($sumSq);

        if ($distance > $threshold) {
            return [
                'valid' => false,
                'distance' => round($distance, 4),
                'message' => "Verifikasi wajah gagal! Wajah tidak cocok dengan data {$user->nama_pegawai}.",
            ];
        }

        return [
            'valid' => true,
            'distance' => round($distance, 4),
            'message' => 'Wajah terverifikasi.',
        ];
    }

    /**
     * Verify GPS coordinates against the user's assigned office (or default office) using Haversine formula.
     */
    public function verifyLocation(?float $lat, ?float $lng, ?User $user = null): array
    {
        $office = ($user && $user->officeSetting) ? $user->officeSetting : OfficeSetting::first();
        if (!$office) {
            return [
                'valid' => false,
                'distance_meters' => null,
                'message' => 'Lokasi kantor belum diatur oleh Admin. Silakan hubungi Admin untuk menambahkan Lokasi Kantor.',
            ];
        }

        if (is_null($lat) || is_null($lng)) {
            return [
                'valid' => false,
                'distance_meters' => null,
                'message' => 'Lokasi GPS tidak terdeteksi. Aktifkan izin lokasi pada browser Anda.',
            ];
        }

        $distance = $this->haversineDistanceMeters(
            (float) $office->latitude,
            (float) $office->longitude,
            $lat,
            $lng
        );

        $rounded = round($distance, 1);

        if ($distance > $office->radius_meters) {
            return [
                'valid' => false,
                'distance_meters' => $rounded,
                'message' => "Absensi ditolak! Lokasi Anda berada di luar area {$office->nama_kantor} (jarak {$rounded} m, maksimal {$office->radius_meters} m).",
            ];
        }

        return [
            'valid' => true,
            'distance_meters' => $rounded,
            'message' => "Lokasi valid ({$rounded} m dari {$office->nama_kantor}).",
        ];
    }

    /**
     * Compute great-circle distance in meters between two lat/lng points.
     */
    public function haversineDistanceMeters(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadius = 6371000.0;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2)
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2))
            * sin($dLon / 2) * sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }

    /**
     * Decode and store a base64-encoded image under public/uploads/{folder}.
     */
    public function saveBase64Image(string $base64, string $folder, string $prefix): ?string
    {
        if (!preg_match('/^data:image\/(jpeg|jpg|png|webp);base64,/', $base64, $matches)) {
            return null;
        }

        $extension = $matches[1] === 'jpeg' ? 'jpg' : $matches[1];
        $imageData = base64_decode(substr($base64, strpos($base64, ',') + 1), true);
        if ($imageData === false) {
            return null;
        }

        $targetDir = public_path('uploads/' . $folder);
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $filename = $prefix . '_' . time() . '.' . $extension;
        file_put_contents($targetDir . DIRECTORY_SEPARATOR . $filename, $imageData);

        return $folder . '/' . $filename;
    }

    /**
     * Evaluate lateness against configured AttendanceRule and deduct salary automatically if enabled.
     */
    public function evaluateLatenessAndDeduct(User $pegawai, Carbon $checkInTime): array
    {
        $rule = AttendanceRule::first();
        $jamMasukMaks = $rule?->jam_masuk_maksimal ?? '08:00:00';
        $toleransi = (int) ($rule?->toleransi_menit ?? 0);
        $potonganNominal = (int) ($rule?->potongan_telat ?? 0);
        $autoDeduct = (bool) ($rule?->potong_gaji_otomatis ?? false);

        $deadline = Carbon::parse($checkInTime->toDateString() . ' ' . $jamMasukMaks, 'Asia/Jakarta')
            ->addMinutes($toleransi);

        if (!$checkInTime->greaterThan($deadline)) {
            return [
                'is_late' => false,
                'menit_telat' => 0,
                'potongan_gaji' => 0,
                'note' => null,
            ];
        }

        $menitTelat = (int) $deadline->diffInMinutes($checkInTime);
        $potongan = ($autoDeduct && $potonganNominal > 0) ? $potonganNominal : 0;

        if ($potongan > 0) {
            $pegawai->gaji = max(0, (int) ($pegawai->gaji ?? 0) - $potongan);
            $pegawai->save();

            Penggajian::create([
                'id_user' => $pegawai->id,
                'tanggal_gaji' => $checkInTime->toDateString(),
                'jumlah_gaji' => 0,
                'bonus' => 0,
                'potongan' => $potongan,
            ]);
        }

        $note = "Telat ({$menitTelat} menit)";
        if ($potongan > 0) {
            $note .= ' - Potong Rp ' . number_format($potongan, 0, ',', '.');
        }

        return [
            'is_late' => true,
            'menit_telat' => $menitTelat,
            'potongan_gaji' => $potongan,
            'note' => $note,
        ];
    }
}
