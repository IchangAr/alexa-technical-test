<?php

use App\Http\Controllers\AuthController;
use App\Models\DashboardRecord;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect('/dashboard'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Route sementara untuk cek hasil login & RLS
    Route::get('/dashboard', function () {
        $records = DashboardRecord::all();
        return response()->json([
            'user' => auth()->user()->name,
            'office_access' => auth()->user()->office_access,
            'total_records_dari_rls' => $records->count(),
            'offices_yang_terambil' => $records->pluck('office')->unique()->values(),
        ]);
    })->name('dashboard');

    Route::get('/components', fn () => 'Halaman Component Library')
        ->middleware('access:can_view_components')
        ->name('components');

    Route::get('/users', fn () => 'Halaman User Management')
        ->middleware('access:can_manage_users')
        ->name('users');
});