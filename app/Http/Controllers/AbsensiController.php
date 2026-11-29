<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\AttendanceRule;
use App\Models\OfficeSetting;
use App\Models\User;
use App\Services\AttendanceBiometricService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class AbsensiController extends Controller
{
    public function __construct(private AttendanceBiometricService $biometric)
    {
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $absensi = Absensi::with('user')->latest()->get();
        $pegawai = User::where('is_admin', 0)->latest()->get();
        $enrolledPegawai = User::where('is_admin', 0)
            ->whereNotNull('face_descriptor')
            ->get(['id', 'nama_pegawai', 'face_descriptor'])
            ->map(function ($u) {
                return [
                    'id' => $u->id,
                    'nama_pegawai' => $u->nama_pegawai,
                    'face_descriptor' => json_decode($u->face_descriptor, true),
                ];
            })
            ->values();
        $officeSetting = OfficeSetting::first();
        $attendanceRule = AttendanceRule::first();

        $jamMasukMaks = $attendanceRule?->jam_masuk_maksimal ?? '08:00:00';
        $toleransi = (int) ($attendanceRule?->toleransi_menit ?? 0);

        $absensi->transform(function ($item) use ($jamMasukMaks, $toleransi) {
            $menitTelat = (int) $item->menit_telat;
            if ($menitTelat === 0 && $item->status !== 'sakit' && !empty($item->jam_masuk)) {
                $deadline = Carbon::parse($item->tanggal_absen . ' ' . $jamMasukMaks)->addMinutes($toleransi);
                $masuk = Carbon::parse($item->tanggal_absen . ' ' . $item->jam_masuk);
                if ($masuk->greaterThan($deadline)) {
                    $menitTelat = (int) $deadline->diffInMinutes($masuk);
                }
            }
            $item->effective_menit_telat = $menitTelat;
            return $item;
        });

        $today = Carbon::today('Asia/Jakarta')->toDateString();
        $todayRecords = $absensi->where('tanggal_absen', $today);
        $todayCount = $todayRecords->count();
        $todayLateCount = $todayRecords->where('effective_menit_telat', '>', 0)->count();
        $todayPotonganTotal = (int) $todayRecords->sum('potongan_gaji');

        // Tandai notifikasi absensi sudah dilihat saat admin membuka halaman absensi
        $latestId = (int) (Absensi::max('id') ?? 0);
        session(['absensi_last_seen_id' => $latestId]);

        return view('admin.absensi.index', compact(
            'absensi',
            'pegawai',
            'enrolledPegawai',
            'officeSetting',
            'attendanceRule',
            'todayCount',
            'todayLateCount',
            'todayPotonganTotal'
        ));
    }

    /**
     * Live notification count for sidebar badge (unread check-ins today).
     */
    public function getNotifications()
    {
        $today = Carbon::today('Asia/Jakarta')->toDateString();
        $lastSeenId = (int) session('absensi_last_seen_id', 0);

        $unreadQuery = Absensi::with('user')
            ->whereDate('tanggal_absen', $today)
            ->where('id', '>', $lastSeenId);

        $count = $unreadQuery->count();
        $latest = $unreadQuery->latest('id')->first();

        return response()->json([
            'count' => $count,
            'latest_id' => $latest?->id ?? $lastSeenId,
            'latest_name' => $latest?->user?->nama_pegawai,
            'latest_time' => $latest?->jam_masuk ? Carbon::parse($latest->jam_masuk)->format('H:i') : null,
            'latest_late' => ($latest?->menit_telat ?? 0) > 0,
        ]);
    }

    /**
     * Save or update attendance lateness & automatic salary deduction rules.
     */
    public function updateAttendanceRule(Request $request)
    {
        $validated = $request->validate([
            'jam_masuk_maksimal' => 'required|date_format:H:i',
            'toleransi_menit' => 'required|integer|min:0|max:240',
            'jam_pulang_minimal' => 'required|date_format:H:i',
            'potongan_telat' => 'required|integer|min:0',
        ]);

        $validated['jam_masuk_maksimal'] .= ':00';
        $validated['jam_pulang_minimal'] .= ':00';
        $validated['potong_gaji_otomatis'] = $request->boolean('potong_gaji_otomatis');

        $rule = AttendanceRule::first();
        if ($rule) {
            $rule->update($validated);
        } else {
            AttendanceRule::create($validated);
        }

        return redirect()->route('absensi.index')->with('success', 'Aturan jam masuk & potongan telat berhasil disimpan!');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return $this->index();
    }

    /**
     * Save or update office geofence settings.
     */
    public function updateOfficeSetting(Request $request)
    {
        $validated = $request->validate([
            'nama_kantor' => 'required|string|max:100',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'radius_meters' => 'required|integer|min:10|max:10000',
        ]);

        $setting = OfficeSetting::first();
        if ($setting) {
            $setting->update($validated);
        } else {
            OfficeSetting::create($validated);
        }

        return redirect()->route('absensi.index')->with('success', 'Pengaturan lokasi kantor berhasil disimpan!');
    }

    /**
     * Register or update a pegawai's face descriptor from the admin panel.
     */
    public function registerFace(Request $request)
    {
        $request->validate([
            'id_user' => 'required|exists:users,id',
            'face_descriptor' => 'required|string',
            'photo_base64' => 'nullable|string',
        ]);

        $descriptor = json_decode($request->face_descriptor, true);
        if (!is_array($descriptor) || count($descriptor) !== 128) {
            return response()->json([
                'success' => false,
                'message' => 'Data deskriptor wajah tidak valid.',
            ], 422);
        }

        $pegawai = User::findOrFail($request->id_user);
        $pegawai->face_descriptor = json_encode(array_map('floatval', $descriptor));

        if ($request->filled('photo_base64')) {
            $savedPath = $this->biometric->saveBase64Image($request->photo_base64, 'faces', 'face_' . $pegawai->id);
            if ($savedPath) {
                $pegawai->face_photo = $savedPath;
            }
        }

        $pegawai->save();

        return response()->json([
            'success' => true,
            'message' => "Wajah untuk {$pegawai->nama_pegawai} berhasil didaftarkan!",
        ]);
    }

    /**
     * Store a newly created resource in storage (Admin Absen Masuk dengan Wajah + Lokasi).
     */
    public function store(Request $request)
    {
        date_default_timezone_set('Asia/Jakarta');

        $request->validate([
            'id_user' => 'required|exists:users,id',
            'face_descriptor' => 'required|string',
            'photo_base64' => 'nullable|string',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ]);

        $pegawai = User::find($request->id_user);
        if (!$pegawai) {
            return $this->respond($request, false, 'Pegawai tidak ditemukan!', 404);
        }

        // 1. Verify office geofence location
        $locationCheck = $this->biometric->verifyLocation((float) $request->latitude, (float) $request->longitude, $pegawai);
        if (!$locationCheck['valid']) {
            return $this->respond($request, false, $locationCheck['message'], 422);
        }

        // 2. Verify face descriptor
        $verification = $this->biometric->verifyFaceDescriptor($pegawai, $request->face_descriptor);
        if (!$verification['valid']) {
            return $this->respond($request, false, $verification['message'], 422);
        }

        // Check if already checked in today
        $sudahAbsen = Absensi::where('id_user', $pegawai->id)
            ->whereDate('tanggal_absen', Carbon::today('Asia/Jakarta'))
            ->first();

        if ($sudahAbsen) {
            return $this->respond($request, false, "{$pegawai->nama_pegawai} sudah melakukan Absen Hari Ini!", 409);
        }

        $currentTime = Carbon::now('Asia/Jakarta');
        $lateness = $this->biometric->evaluateLatenessAndDeduct($pegawai, $currentTime);

        $photoPath = null;
        if ($request->filled('photo_base64')) {
            $photoPath = $this->biometric->saveBase64Image($request->photo_base64, 'absensi', 'masuk_' . $pegawai->id);
        }

        Absensi::create([
            'id_user' => $pegawai->id,
            'tanggal_absen' => $currentTime->toDateString(),
            'jam_masuk' => $currentTime->toTimeString(),
            'note' => $lateness['note'],
            'menit_telat' => $lateness['menit_telat'],
            'potongan_gaji' => $lateness['potongan_gaji'],
            'photo' => $photoPath,
            'metode_absen' => 'face_recognition',
            'face_distance' => $verification['distance'],
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'distance_meters' => $locationCheck['distance_meters'],
        ]);

        return $this->respond($request, true, "Absen Masuk wajah untuk {$pegawai->nama_pegawai} berhasil disimpan!");
    }

    /**
     * Update the specified resource in storage (Admin Absen Pulang dengan Wajah + Lokasi).
     */
    public function update(Request $request, $id)
    {
        date_default_timezone_set('Asia/Jakarta');

        $request->validate([
            'face_descriptor' => 'required|string',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ]);

        $absensi = Absensi::with('user')->find($id);
        if (!$absensi || !$absensi->user) {
            return $this->respond($request, false, 'Data absensi tidak ditemukan.', 404);
        }

        if (!is_null($absensi->jam_keluar)) {
            return $this->respond($request, false, 'Pegawai sudah melakukan absen pulang hari ini.', 409);
        }

        $locationCheck = $this->biometric->verifyLocation((float) $request->latitude, (float) $request->longitude, $absensi->user);
        if (!$locationCheck['valid']) {
            return $this->respond($request, false, $locationCheck['message'], 422);
        }

        $verification = $this->biometric->verifyFaceDescriptor($absensi->user, $request->face_descriptor);
        if (!$verification['valid']) {
            return $this->respond($request, false, $verification['message'], 422);
        }

        $absensi->jam_keluar = Carbon::now('Asia/Jakarta')->toTimeString();
        $absensi->save();

        return $this->respond($request, true, "Absen Pulang wajah untuk {$absensi->user->nama_pegawai} berhasil disimpan!");
    }

    private function respond(Request $request, bool $success, string $message, int $status = 200)
    {
        if ($request->expectsJson()) {
            return response()->json([
                'success' => $success,
                'message' => $message,
            ], $success ? 200 : $status);
        }

        return redirect()->route('absensi.index')->with($success ? 'success' : 'error', $message);
    }
}
