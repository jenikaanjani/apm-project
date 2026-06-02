<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LaporanMasukController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MasyarakatController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\KategoriPengaduanController;
use App\Http\Controllers\GenerateReportController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LoginAdminController;
use  App\Http\Controllers\UsersPengaduankuController;
use App\Http\Controllers\UserProfileController;

Route::get('/', function () {
    return view('pages.users.index');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::resource('/masyarakat', MasyarakatController::class)->names('masyarakat');
Route::resource('/pegawai', PegawaiController::class)->names('pegawai');
Route::resource('/kategori', KategoriPengaduanController::class)->names('kategori');
Route::get('/laporan-masuk', [LaporanMasukController::class, 'index'])->name('laporan.index');
Route::get('/laporan-masuk/detail/{id}',[LaporanMasukController::class, 'detail'])->name('laporan.detail');
Route::get('/generatereport', [GenerateReportController::class, 'index'])->name('report.index');
Route::get('/generatereport/periode', [GenerateReportController::class, 'periode'])->name('report.periode');
Route::get('/generatereport/rekap', [GenerateReportController::class, 'rekap'])->name('report.rekap');
Route::get('/profile',[ProfileController::class, 'index'])->name('profile.index');
Route::get('/profile/detail', [ProfileController::class, 'detail'])->name('profile.detail');
Route::get('/loginadmin',[LoginAdminController::class, 'index'])->name('loginadmin');

Route::resource('/pengaduanku', UsersPengaduankuController::class);
Route::get('/profileuser',[UserProfileController::class, 'index']);

//Authentication Admin
Route::post('/authadmin', [LoginAdminController::class, 'authadmin']);
Route::post('/getDetailLaporan', [LaporanMasukController::class, 'getDetailLaporan']);