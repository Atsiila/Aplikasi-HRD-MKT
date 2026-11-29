<?php

use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BackupDatabaseExport;
use App\Http\Controllers\BerkasController;
use App\Http\Controllers\CutisController;
use App\Http\Controllers\JabatanController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LokasiKantorController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\PenggajianController;
use App\Http\Controllers\RekrutmenController;
use App\Http\Controllers\SocialiteController;
use App\Http\Controllers\UserProfileController;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\WilayahController;
use App\Http\Middleware\isAdmin;;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });
Route::get('/', [LoginController::class, 'showLoginForm'])->name('login');

// Auth::routes();

Auth::routes([
    'register' => false,
]);

Route::group(['prefix' => 'admin', 'middleware' => ['auth', isAdmin::class]], function () {
    Route::get('dashboard', [App\Http\Controllers\HomeController::class, 'index'])->name('home');


    

    //Route Jabatan
    Route::get('jabatan', [JabatanController::class, 'index'])->name('jabatan.index');
    Route::post('jabatan', [JabatanController::class, 'store'])->name('jabatan.store');
    Route::put('jabatan/{id}', [JabatanController::class, 'update'])->name('jabatan.update');
    Route::delete('jabatan/{id}', [JabatanController::class, 'destroy'])->name('jabatan.destroy');

    // Route pegawai
    Route::get('pegawai/akun', [PegawaiController::class, 'indexAdmin'])->name('pegawai.admin');
    Route::get('pegawai', [PegawaiController::class, 'index'])->name('pegawai.index');
    Route::get('pegawai/create', [PegawaiController::class, 'create'])->name('pegawai.create');
    Route::post('pegawai', [PegawaiController::class, 'store'])->name('pegawai.store');
    Route::get('pegawai/{id}/edit', [PegawaiController::class, 'edit'])->name('pegawai.edit');
    Route::put('pegawai/{id}', [PegawaiController::class, 'update'])->name('pegawai.update');
    Route::delete('pegawai/{id}', [PegawaiController::class, 'destroy'])->name('pegawai.destroy');

    //Route Penggajian
    Route::get('penggajian', [PenggajianController::class, 'index'])->name('penggajian.index');
    Route::post('penggajian', [PenggajianController::class, 'store'])->name('penggajian.store');
    Route::put('penggajian/{id}', [PenggajianController::class, 'update'])->name('penggajian.update');
    Route::delete('penggajian/{id}', [PenggajianController::class, 'destroy'])->name('penggajian.destroy');

    //Route absensi
    Route::get('absensi', [AbsensiController::class, 'index'])->name('absensi.index');
    Route::get('absensi/create', [AbsensiController::class, 'create'])->name('absensi.create');
    Route::get('absensi/notifikasi', [AbsensiController::class, 'getNotifications'])->name('absensi.notifications');
    Route::post('absensi', [AbsensiController::class, 'store'])->name('absensi.store');
    Route::put('absensi/{id}', [AbsensiController::class, 'update'])->name('absensi.update');
    Route::post('absensi/face-register', [AbsensiController::class, 'registerFace'])->name('absensi.face.register');
    Route::post('absensi/office-setting', [AbsensiController::class, 'updateOfficeSetting'])->name('absensi.office.update');
    Route::post('absensi/rule', [AbsensiController::class, 'updateAttendanceRule'])->name('absensi.rule.update');

    //Route Lokasi Kantor
    Route::get('lokasi-kantor', [LokasiKantorController::class, 'index'])->name('lokasi-kantor.index');
    Route::get('lokasi-kantor/ip-location', [LokasiKantorController::class, 'ipLocation'])->name('lokasi-kantor.ip');
    Route::post('lokasi-kantor', [LokasiKantorController::class, 'store'])->name('lokasi-kantor.store');
    Route::put('lokasi-kantor/{id}', [LokasiKantorController::class, 'update'])->name('lokasi-kantor.update');
    Route::delete('lokasi-kantor/{id}', [LokasiKantorController::class, 'destroy'])->name('lokasi-kantor.destroy');

    //Route rekrutmen
    Route::get('rekrutmen', [RekrutmenController::class, 'index'])->name('rekrutmen.index');
    Route::post('rekrutmen', [RekrutmenController::class, 'store'])->name('rekrutmen.store');
    Route::put('rekrutmen/{id}', [RekrutmenController::class, 'update'])->name('rekrutmen.update');
    Route::delete('rekrutmen/{id}', [RekrutmenController::class, 'destroy'])->name('rekrutmen.destroy');

    //Route cuti
    // Route::resource('cuti', CutisController::class);
    // Route cuti Tanpa Resource
    Route::get('cuti/menu', [CutisController::class, 'menu'])->name('cuti.menu');
    Route::get('cuti/lihatcuti', [CutisController::class, 'lihatmenu'])->name('cuti.lihatcuti');
    Route::get('cuti/notifications', [CutisController::class, 'getNotifications'])->name('cuti.notifications');
    Route::put('/cuti/approve/{id}', [CutisController::class, 'approve'])->name('cuti.approve');
    Route::put('/cuti/reject/{id}', [CutisController::class, 'reject'])->name('cuti.reject');
    Route::get('/izin-sakit', [WelcomeController::class, 'izinSakit'])->name('izin.sakit');
    Route::get('/izin-sakit/notifikasi', [WelcomeController::class, 'getIzinSakitHariIni'])->name('izin.sakit.notif');

    


    //Route berkas
    Route::get('berkas', [BerkasController::class, 'index'])->name('berkas.index');
    Route::post('berkas', [BerkasController::class, 'store'])->name('berkas.store');
    Route::delete('berkas/{id}', [BerkasController::class, 'destroy'])->name('berkas.destroy');

    

    //Route laporan
   
Route::get('/laporan/pegawai', [LaporanController::class, 'pegawai'])->name('laporan.pegawai');
Route::get('/laporan/pegawai/pdf', [LaporanController::class, 'lihatPDFPegawai'])->name('laporan.pegawai.pdf');
Route::get('/laporan/pegawai/excel', [LaporanController::class, 'exportExcelPegawai'])->name('laporan.pegawai.excel');
    Route::get('laporan/absensi', [LaporanController::class, 'absensi'])->name('laporan.absensi');
    Route::get('/laporan/absensi/pdf', [LaporanController::class, 'lihatPDFAbsensi'])->name('laporan.absensi.lihat-pdf');

    Route::get('laporan/cuti', [LaporanController::class, 'cuti'])->name('laporan.cuti');
    Route::get('/laporan/cuti/lihat-pdf', [LaporanController::class, 'lihatPDFCuti'])->name('laporan.cuti.lihat-pdf');

    //Route Buat Backup Database
    Route::get('/export-database', [BackupDatabaseExport::class, 'export'])->name('export-database');

    //Route Log Aktivitas Admin
    Route::get('activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');

});


Route::get('/get-provinsi', [WilayahController::class, 'getProvinsi']);
Route::get('/get-kota/{provinsiId}', [WilayahController::class, 'getKota']);
Route::get('/get-kecamatan/{kotaId}', [WilayahController::class, 'getKecamatan']);
Route::get('/get-kelurahan/{kecamatanId}', [WilayahController::class, 'getKelurahan']);

// LOGIN GOOGLE
Route::get('/redirect', [SocialiteController::class, 'redirect'])->name('redirect')->middleware('guest');
Route::get('/callback', [SocialiteController::class, 'callback'])->name('callback')->middleware('guest');
Route::get('/logout', [SocialiteController::class, 'logout'])->name('socialite.logout')->middleware('auth');

Route::group(['prefix' => 'user', 'middleware' => ['auth']], function () {
    Route::get('dashboard', function () {
        return view('user.dashboard.index');
    });
    // Route::get('dashboard', [HomeController::class, 'index1'])->name('dashboard');

    Route::get('absensi', [WelcomeController::class, 'index'])->name('welcome.index');
    Route::post('absensi', [WelcomeController::class, 'store'])->name('welcome.store');
    Route::put('absensi/{id}', [WelcomeController::class, 'update'])->name('welcome.update');
    Route::post('absensi/face-register', [WelcomeController::class, 'registerFace'])->name('welcome.face.register');
    Route::post('absen-sakit', [WelcomeController::class, 'absenSakit'])->name('welcome.absenSakit');

    Route::get('penggajian', [PenggajianController::class, 'index1'])->name('penggajian.index1');



    Route::get('profile', [UserProfileController::class, 'index'])->name('user.profile.index');
    Route::put('profile', [UserProfileController::class, 'update'])->name('user.profile.update');

    Route::get('cuti', [CutisController::class, 'index'])->name('cuti.index');
    Route::post('/cuti/store', [CutisController::class, 'store'])->name('cuti.store');

});
