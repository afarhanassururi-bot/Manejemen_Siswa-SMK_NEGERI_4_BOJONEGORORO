
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\AuthController;
use App\Http\Middleware\CekLogin;

// Halaman Login
Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'login'])
    ->name('login');

Route::post('/login', [AuthController::class, 'prosesLogin'])
    ->name('login.proses');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

// Halaman Data Siswa (Harus Login)
Route::middleware([CekLogin::class])->group(function () {

    Route::get('/siswa', [SiswaController::class, 'index'])
        ->name('siswa.index');

    Route::get('/siswa/create', [SiswaController::class, 'create'])
        ->name('siswa.create');

    Route::post('/siswa', [SiswaController::class, 'store'])
        ->name('siswa.store');

    Route::get('/siswa/{siswa}', [SiswaController::class, 'show'])
        ->name('siswa.show');

    Route::get('/siswa/{siswa}/edit', [SiswaController::class, 'edit'])
        ->name('siswa.edit');

    Route::put('/siswa/{siswa}', [SiswaController::class, 'update'])
        ->name('siswa.update');

    Route::delete('/siswa/{siswa}', [SiswaController::class, 'destroy'])
        ->name('siswa.destroy');

});
