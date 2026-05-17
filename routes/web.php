<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Client\LandingController;
use App\Http\Controllers\Client\SilsilahController;
use App\Http\Controllers\Client\ProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;

// Landing
Route::get('/', [LandingController::class, 'index'])->name('landing');

// Auth - guest only (redirect ke dashboard jika sudah login)
Route::middleware('guest')->group(function () {
    Route::get('/login',    [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login',   [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('register');
    Route::post('/register',[RegisterController::class, 'register']);
});
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Client
Route::middleware(['auth'])->prefix('app')->name('client.')->group(function () {
    Route::get('/dashboard', [SilsilahController::class, 'dashboard'])->name('dashboard');

    // Profile
    Route::get('/profile',          [ProfileController::class, 'show'])->name('profile');
    Route::post('/profile',         [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/password',[ProfileController::class, 'updatePassword'])->name('profile.password');

    // Silsilah CRUD
    Route::post('/silsilah',              [SilsilahController::class, 'store'])->name('silsilah.store');
    Route::put('/silsilah/{silsilah}',    [SilsilahController::class, 'update'])->name('silsilah.update');
    Route::delete('/silsilah/{silsilah}', [SilsilahController::class, 'destroy'])->name('silsilah.destroy');

    // Tree
    Route::get('/silsilah/{silsilah}/tree',          [SilsilahController::class, 'tree'])->name('silsilah.tree');
    Route::get('/silsilah/{silsilah}/tree-data',     [SilsilahController::class, 'getTreeData'])->name('silsilah.tree.data');
    Route::get('/silsilah/{silsilah}/pdf',           [SilsilahController::class, 'exportPdf'])->name('silsilah.pdf');

    // Member CRUD (AJAX)
    Route::post('/silsilah/{silsilah}/member',                    [SilsilahController::class, 'storeMember'])->name('member.store');
    Route::post('/silsilah/{silsilah}/member/{member}/update',    [SilsilahController::class, 'updateMember'])->name('member.update');
    Route::delete('/silsilah/{silsilah}/member/{member}',         [SilsilahController::class, 'destroyMember'])->name('member.destroy');
    Route::post('/silsilah/{silsilah}/member/{member}/position',  [SilsilahController::class, 'updatePosition'])->name('member.position');

    // Relation CRUD (AJAX)
    Route::post('/silsilah/{silsilah}/relation',              [SilsilahController::class, 'storeRelation'])->name('relation.store');
    Route::post('/silsilah/{silsilah}/relation/{relation}/update', [SilsilahController::class, 'updateRelation'])->name('relation.update');
    Route::delete('/silsilah/{silsilah}/relation/{relation}', [SilsilahController::class, 'destroyRelation'])->name('relation.destroy');
});

// Admin
Route::middleware(['auth','admin'])->prefix('webmin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Manage Users (CRUD)
    Route::get('/users',                [UserController::class, 'index'])->name('users.index');
    Route::post('/users',               [UserController::class, 'store'])->name('users.store');
    Route::get('/users/{user}',         [UserController::class, 'show'])->name('users.show');
    Route::post('/users/{user}/update', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}',      [UserController::class, 'destroy'])->name('users.destroy');
    Route::post('/users/{user}/toggle', [UserController::class, 'toggleActive'])->name('users.toggle');
    Route::get('/users/export/pdf',     [UserController::class, 'exportPdf'])->name('users.pdf');

    // Admin Accounts CRUD
    Route::get('/accounts',            [UserController::class, 'adminAccounts'])->name('accounts.index');
    Route::post('/accounts',           [UserController::class, 'storeAdmin'])->name('accounts.store');
    Route::post('/accounts/{user}',    [UserController::class, 'updateAdmin'])->name('accounts.update');
    Route::delete('/accounts/{user}',  [UserController::class, 'destroyAdmin'])->name('accounts.destroy');
});
