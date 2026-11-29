<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Cutis;
use App\Models\User;
use Illuminate\Support\Carbon;
class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $pegawai = User::all();
        $totalPegawai = User::where('is_admin', 0)->count();
        $totalPenggajian = User::sum('gaji');

        $today = Carbon::today('Asia/Jakarta')->toDateString();
        $hadirHariIni = Absensi::whereDate('tanggal_absen', $today)
            ->where('status', '!=', 'sakit')
            ->count();
        $cutiPending = Cutis::where('status_cuti', 'Menunggu')->count();
        $izinSakitHariIni = Absensi::whereDate('tanggal_absen', $today)
            ->where('status', 'sakit')
            ->count();

        // Menghitung absensi berdasarkan status
        $absensiHadir = Absensi::where('status', 'Hadir')->count();
        $absensiPulang = Absensi::where('status', 'Pulang')->count();
        $absensiSakit = Absensi::where('status', 'sakit')->count();

        // Data absensi dihitung berdasarkan tahun
        $absensiPerTahun = Absensi::selectRaw('YEAR(tanggal_absen) as tahun, COUNT(*) as jumlah')
            ->groupBy('tahun')
            ->orderBy('tahun', 'asc')
            ->pluck('jumlah', 'tahun');

        // Mengirim semua data ke view
        return view('home', compact(
            'pegawai',
            'totalPegawai',
            'totalPenggajian',
            'hadirHariIni',
            'cutiPending',
            'izinSakitHariIni',
            'absensiHadir',
            'absensiPulang',
            'absensiSakit',
            'absensiPerTahun'
        ));
    }
    

}
