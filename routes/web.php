<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\BerandaController;

use App\Http\Controllers\Admin\DataDiriController;

use App\Http\Controllers\AktivitasController;
use App\Http\Controllers\KontakController;


Route::get('/', [BerandaController::class, 'index'])->name('beranda');


Route::get('/datadiri', [DataDiriController::class, 'index'])->name('datadiri');

Route::resource('aktivitas', AktivitasController::class)
    ->parameters(['aktivitas' => 'aktivitas'])
    ->names([
        'index' => 'aktivitas',
        'create' => 'aktivitas.create',
        'store' => 'aktivitas.store',
        'edit' => 'aktivitas.edit',
        'update' => 'aktivitas.update',
        'destroy' => 'aktivitas.destroy',
    ]);

Route::get('/kontak', [KontakController::class, 'index'])->name('kontak');


// Admin route group
Route::prefix('admin')->name('admin.')->group(function () {
    // Rute Login (tidak perlu middleware)
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.submit');

    // Rute yang memerlukan Autentikasi Admin
    Route::middleware([\App\Http\Middleware\Authenticate::class])->group(function () {
        // Rute Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Rute Resource Users
        // URL: /admin/users
        // Nama Rute: admin.user.index, admin.user.create, dst.
        Route::resource('users', UserController::class)->names([
            'index' => 'user.index',
            'create' => 'user.create',
            'store' => 'user.store',
            'edit' => 'user.edit',
            'update' => 'user.update',
            'destroy' => 'user.destroy'
        ]);

        // Rute-rute admin lain di sini
        // Contoh: Route::get('/settings', ...);
    });
});

// Rute Logout Admin (dibiarkan di luar group admin.middleware)
Route::post('/admin/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/admin/login')->with('success', 'Anda telah logout.');
})->name('admin.logout');
