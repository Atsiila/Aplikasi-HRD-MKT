<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\ActivityLog;
use App\Models\OfficeSetting;
use App\Models\User;
use App\Services\AttendanceBiometricService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class WelcomeController extends Controller
{
    public function __construct(private AttendanceBiometricService $biometric)
    {
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $absensi = Absensi::where('id_user', Auth::id())
            ->whereDate('tanggal_absen', Carbon::today())
            ->orderBy('jam_masuk', 'desc')
            ->get();
        $izinSakit = Absensi::where('status', 'sakit')->get();
        $izinSakitCount = $izinSakit->count();

        $pegawai = User::all();
        $officeSetting = Auth::user()->officeSetting ?? OfficeSetting::first();

        return view('user.absensi.index', compact('absensi', 'pegawai', 'izinSakit', 'izinSakitCount', 'officeSetting'));

    }

    /**
     * Show the form for creating a new resource.
     */

    /**
     * Register or update the authenticated user's face descriptor and reference photo.
     */
    public function registerFace(Request $request)
    {
        $request->validate([
            'face_descriptor' => 'required|string',
            'photo_base64' => 'nullable|string',
        ]);

        $descriptor = json_decode($request->face_descriptor, true);
        if (!is_array($descriptor) || count($descriptor) !== 128) {
            return response()->json([
                'success' => false,
                'message' => 'Data deskriptor wajah tidak valid. Pastikan wajah terlihat jelas di kamera.',
            ], 422);
        }

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $user->face_descriptor = json_encode(array_map('floatval', $descriptor));

        if ($request->filled('photo_base64')) {
            $savedPath = $this->biometric->saveBase64Image($request->photo_base64, 'faces', 'face_' . $user->id);
            if ($savedPath) {
                $user->face_photo = $savedPath;
            }
        }

        $user->save();

        ActivityLog::record(
            'face_register',
            "{$user->nama_pegawai} mendaftarkan / memperbarui foto wajah absensi",
            null,
            $user->id
        );

        return response()->json([
            'success' => true,
            'message' => 'Wajah berhasil didaftarkan! Anda sekarang dapat melakukan absensi wajah.',
        ]);
    }

    /**
     * Store a newly created resource in storage (Absen Masuk dengan Wajah + Lokasi).
     */
    public function store(Request $request)
    {
        date_default_timezone_set('Asia/Jakarta');

        $request->validate([
            'face_descriptor' => 'required|string',
            'photo_base64' => 'nullable|string',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ]);

        $currentTime = Carbon::now('Asia/Jakarta');

        /** @var \App\Models\User|null $pegawai */
        $pegawai = Auth::user();
        if (!$pegawai) {
            return $this->respond($request, false, 'User tidak ditemukan!', 404);
        }

        // 1. Verify office geofence location
        $locationCheck = $this->biometric->verifyLocation((float) $request->latitude, (float) $request->longitude, $pegawai);
        if (!$locationCheck['valid']) {
            return $this->respond($request, false, $locationCheck['message'], 422);
        }

        // 2. Verify face descriptor against registered face
        $verification = $this->biometric->verifyFaceDescriptor($pegawai, $request->face_descriptor);
        if (!$verification['valid']) {
            return $this->respond($request, false, $verification['message'], 422);
        }

        // Check if the user has already recorded attendance today
        $sudahAbsen = Absensi::where('id_user', $pegawai->id)
            ->whereDate('tanggal_absen', Carbon::today('Asia/Jakarta'))
            ->first();

        if ($sudahAbsen) {
            return $this->respond($request, false, 'Anda telah melakukan Absen Hari Ini!', 409);
        }

        // Check for lateness and deduct salary automatically if configured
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

        ActivityLog::record(
            'absen_masuk',
            "{$pegawai->nama_pegawai} melakukan absen masuk pukul {$currentTime->format('H:i')}" . ($lateness['note'] ? " ({$lateness['note']})" : ''),
            null,
            $pegawai->id
        );

        return $this->respond($request, true, 'Absen Masuk dengan wajah & lokasi berhasil disimpan!');
    }

    /**
     * Update the specified resource in storage (Absen Pulang dengan Wajah + Lokasi).
     */
    public function update(Request $request, $id)
    {
        date_default_timezone_set('Asia/Jakarta');

        $request->validate([
            'face_descriptor' => 'required|string',
            'photo_base64' => 'nullable|string',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ]);

        $currentTime = Carbon::now('Asia/Jakarta');
        $today = Carbon::today('Asia/Jakarta')->format('Y-m-d');

        /** @var \App\Models\User $pegawai */
        $pegawai = Auth::user();

        $locationCheck = $this->biometric->verifyLocation((float) $request->latitude, (float) $request->longitude, $pegawai);
        if (!$locationCheck['valid']) {
            return $this->respond($request, false, $locationCheck['message'], 422);
        }

        $verification = $this->biometric->verifyFaceDescriptor($pegawai, $request->face_descriptor);
        if (!$verification['valid']) {
            return $this->respond($request, false, $verification['message'], 422);
        }

        $absensi = Absensi::where('id_user', $pegawai->id)
            ->where('tanggal_absen', $today)
            ->first();

        if (!$absensi) {
            return $this->respond($request, false, 'Data absensi tidak ditemukan untuk hari ini.', 404);
        }

        if (is_null($absensi->jam_keluar)) {
            $absensi->jam_keluar = $currentTime->toTimeString();
            $absensi->save();

            ActivityLog::record(
                'absen_pulang',
                "{$pegawai->nama_pegawai} melakukan absen pulang pukul {$currentTime->format('H:i')}",
                null,
                $pegawai->id
            );

            return $this->respond($request, true, 'Absen pulang dengan wajah & lokasi berhasil disimpan!');
        }

        return $this->respond($request, false, 'Anda sudah melakukan absen pulang hari ini.', 409);
    }

    /**
     * Return JSON for AJAX requests or redirect back for standard form submissions.
     */
    private function respond(Request $request, bool $success, string $message, int $status = 200)
    {
        if ($request->expectsJson()) {
            return response()->json([
                'success' => $success,
                'message' => $message,
            ], $success ? 200 : $status);
        }

        return redirect()->route('welcome.index')->with($success ? 'success' : 'error', $message);
    }

    public function absenSakit(Request $request)
    {
        $id_user = Auth::user()->id;
        $tanggal_absen = \Carbon\Carbon::today('Asia/Jakarta')->format('Y-m-d');

        // Cek apakah sudah ada absen di tanggal ini
        $absensi = Absensi::where('id_user', $id_user)->where('tanggal_absen', $tanggal_absen)->first();

        if ($absensi) {
            return redirect()->back()->with('error', 'Anda sudah absen hari ini');
        }

        // Simpan absen sakit
        $absensi = new Absensi();
        $absensi->id_user = $id_user;
        $absensi->tanggal_absen = $tanggal_absen;
        $absensi->status = 'sakit';
        $absensi->note = $request->note;

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads'), $filename);
            $absensi->photo = $filename;
        }
        $absensi->save();

        return redirect()->back()->with('success', 'Absen sakit berhasil disimpan');
    }

    public function izinSakit(Request $request)
    {
        // Mengambil data pegawai
        $pegawai = User::all();
    
        // Mengambil data absensi semua
        $allIzinSakit = Absensi::where('status', 'sakit')
            ->orderBy('created_at', 'desc')
            ->get();
    
        // Mengambil data izin sakit hanya untuk hari ini
        $today = Carbon::today('Asia/Jakarta')->toDateString();
        
        $izinSakitHariIni = Absensi::where('status', 'sakit')
            ->whereDate('tanggal_absen', $today)
            ->orderBy('created_at', 'desc')
            ->get();
    
        // Menghitung jumlah izin sakit hari ini
        $izinSakitCount = $izinSakitHariIni->count();
    
        return view('admin.izin.sakit', compact('izinSakitHariIni', 'izinSakitCount', 'allIzinSakit', 'pegawai'));
    }
    
    /**
     * Remove the specified resource from storage.
     */
    public function getIzinSakitHariIni()
    {
        $today = Carbon::today();
        $izinSakitCount = Absensi::where('status', 'sakit')
            ->whereDate('tanggal_absen', $today)
            ->count();
    
        return response()->json(['count' => $izinSakitCount]);
    }
    
    
    // Ketika user membuka halaman izin sakit, reset notifikasi
    public function resetIzinSakitNotif()
    {
        session(['izin_sakit_notif' => 0]); // Reset notifikasi di session
        return response()->json(['success' => true]);
    }
}
