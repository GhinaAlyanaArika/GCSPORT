<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\JadwalController as AdminJadwalController;
use App\Http\Controllers\Admin\LogController;
use App\Http\Controllers\Admin\PaketController as AdminPaketController;
use App\Http\Controllers\Admin\PelatihController as AdminPelatihController;
use App\Http\Controllers\Admin\PembayaranController as AdminPembayaranController;
use App\Http\Controllers\Admin\PendaftarController as AdminPendaftarController;
use App\Http\Controllers\Admin\PengaturanController;
use App\Http\Controllers\Admin\PesanKontakController;
use App\Http\Controllers\Admin\ProgramController as AdminProgramController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CekStatusController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\PelatihController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\RegistrationController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman publik
|--------------------------------------------------------------------------
*/
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/about', [PublicController::class, 'about'])->name('about');
Route::get('/free-trial', [PublicController::class, 'freeTrial'])->name('free-trial');
// Menu Memberships dihapus: paket kini ada di halaman setiap program (tombol Join Member)
Route::get('/memberships', fn () => redirect()->route('program.index'))->name('memberships');

// Program: 4 kotak kecil → klik → detail program
Route::get('/program', [ProgramController::class, 'index'])->name('program.index');
Route::get('/program/{program:slug}', [ProgramController::class, 'show'])->name('program.show');

// Profil lengkap pelatih
Route::get('/pelatih/{pelatih:slug}', [PelatihController::class, 'show'])->name('pelatih.show');

// Kontak
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:10,1')->name('contact.store');
Route::get('/contact/terkirim', [ContactController::class, 'sent'])->name('contact.sent');

// Pendaftaran (form 3 langkah)
Route::get('/register', [RegistrationController::class, 'create'])->name('register');
Route::post('/register', [RegistrationController::class, 'store'])->middleware('throttle:10,1')->name('register.store');
Route::get('/register/sukses/{pendaftar:token}', [RegistrationController::class, 'success'])->name('register.success');

// Pembayaran & invoice (diakses lewat token rahasia)
Route::get('/pembayaran/{pendaftar:token}', [PembayaranController::class, 'show'])->name('pembayaran.show');
Route::post('/pembayaran/{pendaftar:token}', [PembayaranController::class, 'store'])->middleware('throttle:10,1')->name('pembayaran.store');
Route::get('/invoice/{pendaftar:token}', [InvoiceController::class, 'show'])->name('invoice.show');

// Cek status pendaftaran & perpanjangan paket
Route::get('/cek-status', [CekStatusController::class, 'index'])->middleware('throttle:30,1')->name('cek-status');
Route::post('/cek-status/perpanjang', [CekStatusController::class, 'perpanjang'])->middleware('throttle:10,1')->name('cek-status.perpanjang');
Route::get('/public-stats', function () {
    return response()->json([
        'siswa_aktif'     => \App\Models\Pendaftar::where('status', 'Aktif')->count(),
        'pendaftar_trial' => \App\Models\Pendaftar::where('tipe', 'free_trial')->count(),
        'anggota_reguler' => \App\Models\Pendaftar::where('tipe', 'reguler')->count(),
        'total_pendaftar' => \App\Models\Pendaftar::count(),
    ]);
})->name('public-stats');

/*
|--------------------------------------------------------------------------
| Autentikasi admin (Pertemuan 7)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/admin/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.process');
});
Route::post('/admin/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| Panel admin — wajib login (auth) + hak akses per role
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {

    Route::get('/', fn () => redirect()->route('admin.dashboard'));
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ---- Admin & Karyawan ----
    Route::middleware('role:admin,karyawan')->group(function () {
        // Pendaftar
        Route::get('/pendaftar', [AdminPendaftarController::class, 'index'])->name('pendaftar.index');
        Route::get('/pendaftar/{pendaftar}', [AdminPendaftarController::class, 'show'])->whereNumber('pendaftar')->name('pendaftar.show');
        Route::put('/pendaftar/{pendaftar}', [AdminPendaftarController::class, 'update'])->whereNumber('pendaftar')->name('pendaftar.update');
        Route::delete('/pendaftar/{pendaftar}', [AdminPendaftarController::class, 'destroy'])->whereNumber('pendaftar')->name('pendaftar.destroy');
        Route::patch('/pendaftar/{pendaftar}/pulihkan', [AdminPendaftarController::class, 'restore'])->whereNumber('pendaftar')->withTrashed()->name('pendaftar.restore');

        // Pembayaran
        Route::get('/pembayaran', [AdminPembayaranController::class, 'index'])->name('pembayaran.index');
        Route::get('/pembayaran/catat', [AdminPembayaranController::class, 'create'])->name('pembayaran.create');
        Route::post('/pembayaran', [AdminPembayaranController::class, 'store'])->name('pembayaran.store');
        Route::patch('/pembayaran/{pembayaran}/konfirmasi', [AdminPembayaranController::class, 'konfirmasi'])->name('pembayaran.konfirmasi');
        Route::patch('/pembayaran/{pembayaran}/tolak', [AdminPembayaranController::class, 'tolak'])->name('pembayaran.tolak');

        // Konten: program & pelatih
        Route::resource('program', AdminProgramController::class)->except('show');
        Route::patch('/program/{program}/toggle', [AdminProgramController::class, 'toggle'])->name('program.toggle');
        Route::resource('pelatih', AdminPelatihController::class)->except('show');

        // Pesan kontak
        Route::resource('pesan', PesanKontakController::class)->only(['index', 'show', 'destroy']);
    });

    // ---- Khusus Admin / Owner ----
    Route::middleware('role:admin')->group(function () {
        Route::resource('paket', AdminPaketController::class)->except('show');
        Route::resource('jadwal', AdminJadwalController::class)->except('show');
        Route::resource('pengguna', UserController::class)->except('show')->parameters(['pengguna' => 'user']);

        Route::get('/pengaturan/pembayaran', [PengaturanController::class, 'edit'])->name('pengaturan.pembayaran');
        Route::put('/pengaturan/pembayaran', [PengaturanController::class, 'update'])->name('pengaturan.pembayaran.update');

        Route::get('/log', [LogController::class, 'index'])->name('log.index');
    });
});
