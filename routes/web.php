<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SppController;
use App\Http\Controllers\Authenticate;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\TunggakanController;
use App\Http\Controllers\RekapController;
// use App\Http\Controllers\PetugasController;

// use App\Http\Controllers\




route::middleware('guest')->group(function () {
    route::get('/login-spp', [Authenticate::class, 'index'])->name('login')->middleware('guest');
    route::post('/login-spp', [Authenticate::class, 'login'])->name('login.store');
    route::get('/register-spp', [Authenticate::class, 'regindex'])->name('register.index');
    route::post('/register-spp', [Authenticate::class, 'register'])->name('register.store');
    route::post('/logout', [Authenticate::class, 'logout'])->name('logout');

    route::redirect('/', 'login-spp');
});





route::middleware('auth:petugas')->group(function () {
    route::get('/getkelas',[KelasController::class,'getkelas'])->name('getkelas');


    route::get('/admin/petugas/{nama}', [PetugasController::class, 'petugas']);
    route::get('/admin/rekap/{id}/detail', [RekapController::class, 'detail'])->name('rekap.detail');
    // route::get('/admin/rekap/file')
    route::get('/admin/rekap/{id}/file', [RekapController::class, 'file'])->name('rekap.file');


    route::resource('/admin/kelas', KelasController::class);
    route::resource('/admin/siswa', SiswaController::class);
    route::resource('/admin/dashboard', DashboardController::class);
    route::resource('/admin/spp', SppController::class);
    route::resource('/admin/pembayaran', PembayaranController::class);
    route::resource('/admin/laporan', LaporanController::class);
    route::resource('/admin/tunggakan', TunggakanController::class);
    route::resource('/admin/rekap', RekapController::class);
    route::resource('/admin/petgas', PetugasController::class);


    route::get('/admin/laporan/{id}/detail', [LaporanController::class, 'detail'])->name('laporan.detail');

    route::get('/admin/siswale/{nama}', [SiswaController::class, 'siswa']);

    route::get('admin/spp/{spp}', [SppController::class, 'spp']);
});
