<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ManagementUserController; 
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\SessionController; 
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\CobaController;
use App\Http\Controllers\Backend\PendidikanController; 
use App\Http\Controllers\Backend\PengalamankerjaController;
use App\Http\Controllers\UploadController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Backend\DashboardController; 
use App\Http\Controllers\Backend\ApiPendidikanController;
use Illuminate\Http\Request;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 1. HALAMAN UTAMA
Route::get('/', function () {
    return view('welcome');
});

// 2. MANAGEMENT USER
Route::resource('user', ManagementUserController::class);

// 3. AUTH & HOME (Laravel UI)
Auth::routes();

Route::get('/home', function() {
    return redirect('/admin/dashboard');
});

// 4. BACKEND & ADMIN AREA (Wajib Login)
Route::get('/dashboard', function () {
    return view('backend.dashboard');
});
    
    // Dashboard Admin
    //Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');
    //Route::prefix('admin')->group(function () {
    //Route::get('/dashboard', function () {
    //    return view('backend.dashboard');
    //})->name('dashboard');
//});

    // ACARA PENDIDIKAN
    Route::resource('pendidikan', PendidikanController::class);
    
    // ACARA PENGALAMAN KERJA
    Route::resource('pengalaman_kerja', PengalamankerjaController::class);
    
    // Profile dengan Middleware CheckAge
    //Route::get('/profile', function () {
        //return "Halaman profil admin yang diproteksi middleware";
    //})->middleware('checkage');

    //Route::get('/users', function () {
        //return "Daftar Pengguna Admin";
    //})->name('users');
//});

// 5. FRONTEND (Area Luar)
Route::group(['namepace' => 'Frontend'], function()
{
    Route::resource('home', HomeController::class);
});

// 6. SESSION TESTING (Acara 17) [cite: 832, 844, 856]
Route::get('/session/create', [SessionController::class, 'create'])->name('session.create');
Route::get('/session/show', [SessionController::class, 'show'])->name('session.show');
Route::get('/session/delete', [SessionController::class, 'delete'])->name('session.delete');

// 7. REQUEST TESTING (Acara 17 & 18) 
// Menangkap data melalui URI & Segment
Route::get('/pegawai/{nama}', [PegawaiController::class, 'index']);

// Menangkap data melalui Formulir & Validasi
Route::get('/formulir', [PegawaiController::class, 'formulir'])->name('formulir');
Route::post('/formulir/proses', [PegawaiController::class, 'proses'])->name('formulir.proses');

// 8. ERROR HANDLING TESTING (Acara 18) 
Route::get('/cobaerror/{nama?}', [CobaController::class, 'index']);

// Upload dan Manipulasi Gambar
Route::get('/upload', [UploadController::class, 'upload'])->name('upload');
Route::post('/upload/proses', [UploadController::class, 'proses_upload'])->name('upload.proses');

Route::post('/upload/resize', [UploadController::class, 'resize_upload'])->name('upload.resize');

Route::get('/dropzone', [UploadController::class, 'dropzone'])->name('dropzone');
Route::post('/dropzone/store', [UploadController::class, 'dropzone_store'])->name('dropzone.store');

Route::get('/pdf_upload', [UploadController::class, 'pdf_upload'])->name('pdf.upload');

Route::post('/pdf/store', [UploadController::class, 'pdf_store'])->name('pdf.store');

// 10. Api 
Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});
Route::get('api_pendidikan', [ApiPendidikanController::class, 'getAll']);
Route::post('api_pendidikan', [ApiPendidikanController::class, 'createPen']);
Route::get('api_pendidikan/{id}', [ApiPendidikanController::class, 'getPen']);
Route::put('api_pendidikan/{id}', [ApiPendidikanController::class, 'updatePen']);
Route::delete('api_pendidikan/{id}', [ApiPendidikanController::class, 'deletePen']);

// 9. TESTING PARAMETER & REGEX
Route::get('/cek-nama/{name?}', function ($name = 'Bagus') {
    return 'Halo ' . $name;
});

Route::get('/cek-id/{id}', function ($id) {
    return 'ID User Anda: ' . $id;
})->where('id', '[0-9]+');