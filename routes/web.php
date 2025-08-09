<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LaserShootController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\InputDataController;

Route::get('/', function () {
    return view('auth.login');
});

// API endpoints untuk dynamic dropdown (outside auth middleware)
Route::get('/api/bagian-by-jenis-laser', [LaserShootController::class, 'getBagianByJenisLaser'])->name('api.bagian-by-jenis-laser');
Route::get('/api/standard-info', [LaserShootController::class, 'getStandardInfo'])->name('api.standard-info');

// Test route to verify API is working
Route::get('/test-api', function() {
    return response()->json([
        'message' => 'API is working',
        'ipl_options' => \App\Services\LaserShootService::getBagianOptions('IPL')
    ]);
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        $laserShoots = \App\Models\LaserShoot::latest()->take(10)->get();
        return view('dashboard.index', compact('laserShoots'));
    })->name('dashboard');

    // Input Data Page - redirect ke laporan IPL
    Route::redirect('/input-data', '/laporan/IPL')->name('input-data.index');
    Route::get('/input-data/laser', [InputDataController::class, 'laser'])->name('input-data.laser');
    Route::get('/input-data/pasien', [InputDataController::class, 'pasien'])->name('input-data.pasien');
    Route::get('/input-data/dokter', [InputDataController::class, 'dokter'])->name('input-data.dokter');
    Route::get('/input-data/beautician', [InputDataController::class, 'beautician'])->name('input-data.beautician');

    // Route untuk laporan per jenis laser
    Route::get('/laporan/{jenisLaser}', [InputDataController::class, 'laporanPerJenis'])->name('laporan.jenis');
    Route::redirect('/laporan', '/laporan/IPL'); // Redirect default ke IPL

    // Laser Shoots routes (only store, edit, update, destroy - no index)
    Route::resource('laser-shoots', LaserShootController::class)->except(['index']);
    
    // Add route name aliases to match what views expect 
    Route::get('/laser', [InputDataController::class, 'laser'])->name('laser.index'); // Add missing laser.index route
    Route::get('/laser/create', [LaserShootController::class, 'create'])->name('laser.create');
    Route::post('/laser', [LaserShootController::class, 'store'])->name('laser.store');
    Route::get('/laser/{laser_shoot}/edit', [LaserShootController::class, 'edit'])->name('laser.edit');
    Route::put('/laser/{laser_shoot}', [LaserShootController::class, 'update'])->name('laser.update');
    Route::delete('/laser/{laser_shoot}', [LaserShootController::class, 'destroy'])->name('laser.destroy');
    
    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Other routes for different sections
    Route::get('/pasien', function () {
        return view('pasien.index');
    })->name('pasien.index');
    
    Route::post('/pasien', [InputDataController::class, 'storePasien'])->name('pasien.store');
    
    Route::get('/dokter', function () {
        return view('dokter.index');
    })->name('dokter.index');
    
    Route::post('/dokter', [InputDataController::class, 'storeDokter'])->name('dokter.store');
    
    Route::get('/beautician', function () {
        return view('beautician.index');
    })->name('beautician.index');
    
    Route::post('/beautician', [InputDataController::class, 'storeBeautician'])->name('beautician.store');
});

require __DIR__.'/auth.php';
