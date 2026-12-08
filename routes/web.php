<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\LoginAdminController;
use App\Http\Controllers\SliderController;
use App\Http\Controllers\ProgramaktifController;
use App\Http\Controllers\ListprogramaktifsController;
use App\Http\Controllers\daftarrogramaktifController;
use App\Models\Listprogramaktif;
use App\Models\Daftarprogramaktif;
use App\Models\tentangkami;
use App\Http\Controllers\tentangskamiController;


use App\Models\Slider;

Route::get('/', function () {
    $sliders  = Slider::orderBy('order', 'asc')->get();
    $programs = Listprogramaktif::latest()->get();
    $programAktifs = Daftarprogramaktif::orderBy('tanggal_pelatihan')->get();
    // $tentangkami = tentangkami::latest()->first();

    return view('welcome', compact('sliders', 'programs', 'programAktifs',));
});

// Unauthenticated Admin Routes (Guest)
Route::middleware('guest:loginadmin')->group(function () {
    Route::get('sesi/loginadmin', [SessionController::class, 'index'])->name('login.admin');
    Route::post('sesi/loginadmin', [SessionController::class, 'loginadmin']);
});

// Authenticated Admin Routes
Route::middleware('auth:loginadmin')->group(function () {
    Route::post('/logoutadmin', [SessionController::class, 'logoutadmin'])->name('logout.admin');

    Route::get('dashboard/dashboardadmin', function () {
        return view('dashboard.dashboardadmin');
    })->name('dashboard.admin');
});

Route::prefix('dashboard/dashboardadmins')->name('dashboard.')->group(function () {
    Route::get('/slider', [SliderController::class, 'index'])->name('sliders.index');
    Route::get('/slider/create', [SliderController::class, 'create'])->name('sliders.create');
    Route::post('/slider', [SliderController::class, 'store'])->name('sliders.store');
    Route::get('/slider/{slider}/edit', [SliderController::class, 'edit'])->name('sliders.edit');
    Route::put('/slider/{slider}', [SliderController::class, 'update'])->name('sliders.update');
    Route::delete('/slider/{slider}', [SliderController::class, 'destroy'])->name('sliders.destroy');
});

// route slider
Route::prefix('dashboard/dashboardadmins')->name('dashboard.')->group(function () {
    Route::resource('sliders', SliderController::class);
    Route::patch('sliders/{slider}/toggle', [SliderController::class, 'toggleStatus'])->name('sliders.toggle');
});

Route::prefix('dashboard/dashboardadmins')->name('admin.')->group(function () {
    // URL: /dashboard/dashboardadmins/tambahprogramaktif
    Route::get('/tambahprogramaktif', [ProgramaktifController::class, 'create'])->name('programaktif.create');
    Route::post('/program-aktif/store', [ProgramaktifController::class, 'store'])->name('programaktif.store');
});

Route::prefix('dashboard/dashboardadmins')->name('admin.')->group(function () {
    Route::get('/daftar-program-aktif', [daftarrogramaktifController::class, 'index'])
        ->name('daftar-program-aktif.index');

    Route::post('/daftar-program-aktif', [daftarrogramaktifController::class, 'store'])
        ->name('daftar-program-aktif.store');
});

Route::prefix('dashboard/dashboardadmins')->name('admin.')->group(function () {
    Route::get('/listprogramaktif/tambah', [ListprogramaktifsController::class, 'index'])->name('listprogramaktif.create');
    Route::post('/listprogramaktif/store', [ListprogramaktifsController::class, 'store'])->name('listprogramaktif.store');
    Route::delete('/listprogramaktif/{id}', [ListprogramaktifsController::class, 'destroy'])->name('listprogramaktif.destroy');
});

Route::get('/lihatsemuaprogramaktif', [daftarrogramaktifController::class, 'lihatSemua'])
    ->name('lihatsemuaprogramaktif');

    Route::prefix('dashboard/dashboardadmins')->name('admin.')->group(function () {
    Route::get('/tentangkami', [tentangskamiController::class, 'index'])->name('tentangkami.index');
    Route::post('/tentangkami/store', [tentangkamiController::class, 'store'])->name('tentangkami.store');
    Route::delete('/tentangkami/{id}', [tentangskamiController::class, 'destroy'])->name('tentangkami.destroy');
});