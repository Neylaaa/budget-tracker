<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KeuanganController;
use App\Http\Controllers\PushNotificationController;
use App\Http\Controllers\NotificationController;

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'loginForm'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'registerForm']);

Route::post('/register', [AuthController::class, 'register']);

Route::post('/logout', [AuthController::class, 'logout']);

/*
|--------------------------------------------------------------------------
| PROTECTED ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */

    Route::get('/', [KeuanganController::class, 'dashboard']);

    /*
    |--------------------------------------------------------------------------
    | PENGELUARAN
    |--------------------------------------------------------------------------
    */

    Route::post('/tambah', [KeuanganController::class, 'store']);

    Route::get('/riwayat', [KeuanganController::class, 'riwayat']);

    Route::get('/hapus/{id}', [KeuanganController::class, 'delete']);

        Route::post(
        '/budget/update',
        [KeuanganController::class, 'updateBudget']
    );

    Route::post(
        '/dana-darurat/ajukan',
        [KeuanganController::class, 'ajukanDanaDarurat']
    );

    Route::post(
        '/push/subscribe',
        [PushNotificationController::class, 'subscribe']
    );

        Route::get(
        '/push/test',
        [PushNotificationController::class, 'test']
    );

    /*
    |--------------------------------------------------------------------------
    | FUTURE PAGE
    |--------------------------------------------------------------------------
    */

    Route::get(
    '/notifikasi',
    [NotificationController::class, 'index']
);

    Route::get(
    '/profil',
    [AuthController::class, 'profil']
);

Route::get(
    '/notifikasi/baca/{id}',
    [NotificationController::class, 'read']
);

Route::post(
    '/profil/update-name',
    [AuthController::class, 'updateName']
);

Route::post(
    '/profil/update-password',
    [AuthController::class, 'updatePassword']
);

});
