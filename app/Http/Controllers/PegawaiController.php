<?php

namespace App\Http\Controllers;

use App\Models\Jabatan;
use App\Models\OfficeSetting;
use App\Models\User;
use App\Services\AttendanceBiometricService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;

class PegawaiController extends Controller
{
    public function __construct(private AttendanceBiometricService $biometric)
    {
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $provinsis = WilayahController::fetchCached('provinces');

        $pegawai = User::where('is_admin', 0)->get()->map(function ($pegawai) use ($provinsis) {
            $pegawai->umur = floor(Carbon::parse($pegawai->tanggal_lahir)->diffInYears(Carbon::now()));

            $provinsi = collect($provinsis)->firstWhere('id', (string) $pegawai->provinsi);
            $pegawai->nama_provinsi = $provinsi ? $provinsi['name'] : 'Provinsi tidak ditemukan';

            $kotas = $pegawai->provinsi ? WilayahController::fetchCached('regencies', (string) $pegawai->provinsi) : [];
            $kota = collect($kotas)->firstWhere('id', (string) $pegawai->kabupaten);
            $pegawai->nama_kota = $kota ? $kota['name'] : 'Kota tidak ditemukan';

            $kecamatans = $pegawai->kabupaten ? WilayahController::fetchCached('districts', (string) $pegawai->kabupaten) : [];
            $kecamatan = collect($kecamatans)->firstWhere('id', (string) $pegawai->kecamatan);
            $pegawai->nama_kecamatan = $kecamatan ? $kecamatan['name'] : 'Kecamatan tidak ditemukan';

            $kelurahans = $pegawai->kecamatan ? WilayahController::fetchCached('villages', (string) $pegawai->kecamatan) : [];
            $kelurahan = collect($kelurahans)->firstWhere('id', (string) $pegawai->kelurahan);
            $pegawai->nama_kelurahan = $kelurahan ? $kelurahan['name'] : 'Kelurahan tidak ditemukan';

            return $pegawai;
        });

        $jabatan = Jabatan::all();
        confirmDelete('Hapus Pegawai!', 'Apakah Anda Yakin?');

        return view('admin.pegawai.index', compact('pegawai', 'jabatan'));
    }
    public function indexAdmin()
    {
        $pegawai = User::where('is_admin', 1)->get();
        return view('admin.pegawai.index', compact('pegawai'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $pegawai = User::all();
        $jabatan = Jabatan::all();
        $kantors = OfficeSetting::all();
        return view('admin.pegawai.create', compact('pegawai', 'jabatan', 'kantors'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_pegawai' => 'required|string|max:255',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|string',
            'alamat' => 'nullable|string',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'tanggal_masuk' => 'nullable|date',
            'gaji' => 'nullable|numeric',
            'status_pegawai' => 'nullable|boolean',
            'id_jabatan' => 'required|exists:jabatans,id',
            'office_setting_id' => 'nullable|exists:office_settings,id',
        ]);

        $pegawai = new User();
        $pegawai->nama_pegawai = $request->nama_pegawai;
        $pegawai->tempat_lahir = $request->tempat_lahir;
        $pegawai->tanggal_lahir = $request->tanggal_lahir;
        $pegawai->jenis_kelamin = $request->jenis_kelamin;
        $pegawai->alamat = $request->alamat;
        $pegawai->email = $request->email;
        $pegawai->password = Hash::make($request->password);
        $pegawai->tanggal_masuk = $request->tanggal_masuk;
        $pegawai->gaji = $request->gaji;
        $pegawai->status_pegawai = $request->status_pegawai ?? 1;
        $pegawai->id_jabatan = $request->id_jabatan;
        $pegawai->office_setting_id = $request->office_setting_id;

        $pegawai->provinsi = $request->provinsi;
        $pegawai->kabupaten = $request->kabupaten;
        $pegawai->kecamatan = $request->kecamatan;
        $pegawai->kelurahan = $request->kelurahan;

        $this->applyFaceData($request, $pegawai);

        $pegawai->save();
        return redirect()->route('pegawai.index')->with('success', 'pegawai berhasil ditambahkan!');

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $pegawai = User::findOrFail($id);
        $jabatan = Jabatan::all();
        $kantors = OfficeSetting::all();
        return view('admin.pegawai.edit', compact('pegawai', 'jabatan', 'kantors'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // Validate the request data
        $request->validate([
            'nama_pegawai' => 'required|string|max:255',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|string',
            'alamat' => 'nullable|string',
            'email' => 'required|email|max:255|unique:users,email,' . $id,
            'tanggal_masuk' => 'required|date',
            'gaji' => 'nullable|numeric',
            'status_pegawai' => 'required|boolean',
            'id_jabatan' => 'required|exists:jabatans,id',
            'office_setting_id' => 'nullable|exists:office_settings,id',
        ]);

        // Select only the fields you want to update, excluding 'umur'
        $data = $request->only([
            'nama_pegawai', 'tempat_lahir', 'tanggal_lahir', 'jenis_kelamin',
            'alamat', 'email', 'tanggal_masuk', 'gaji', 'status_pegawai', 'id_jabatan',
            'office_setting_id', 'provinsi', 'kabupaten', 'kecamatan', 'kelurahan',
        ]);

        // Find the Pegawai record and update it
        $pegawai = User::findOrFail($id);
        $pegawai->fill($data);
        $this->applyFaceData($request, $pegawai);
        $pegawai->save();

        // Redirect back with a success message
        return redirect()->route('pegawai.index')->with('success', 'Pegawai berhasil diubah!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $pegawai = User::find($id);

        if (!$pegawai) {
            return redirect()->route('pegawai.index')->with('danger', 'Pegawai tidak ditemukan!');
        }

        if (Auth::user()->id !== $pegawai->id) {
            $pegawai->delete();
            return redirect()->route('pegawai.index')->with('danger', 'pegawai berhasil dihapus!');
        }

        return redirect()->route('pegawai.index')->with('danger', 'Anda tidak bisa menghapus diri sendiri!');

    }

    /**
     * Apply optional 128-d face descriptor and base64 photo to a User model.
     */
    private function applyFaceData(Request $request, User $pegawai): void
    {
        if (!$request->filled('face_descriptor')) {
            return;
        }

        $descriptor = json_decode($request->face_descriptor, true);
        if (!is_array($descriptor) || count($descriptor) !== 128) {
            return;
        }

        $pegawai->face_descriptor = json_encode(array_map('floatval', $descriptor));

        if ($request->filled('face_photo_base64')) {
            $prefix = 'face_' . ($pegawai->id ?? 'new_' . time());
            $savedPath = $this->biometric->saveBase64Image($request->face_photo_base64, 'faces', $prefix);
            if ($savedPath) {
                $pegawai->face_photo = $savedPath;
            }
        }
    }
}
