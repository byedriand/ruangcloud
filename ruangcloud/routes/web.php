<?php

use App\Http\Controllers\ActivityController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminReportController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DownloadController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\FolderController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicShareController;
use App\Http\Controllers\ShareController;
use App\Http\Controllers\StorageController;
use App\Http\Controllers\TrashController;
use App\Http\Controllers\UploadController;
use App\Http\Middleware\EnsureRole;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('landing');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.store');
// Pintu masuk administrator tersembunyi (tidak ditautkan dari halaman mana
// pun): akun admin hanya bisa masuk lewat sini, akun pengguna hanya lewat
// /login biasa.
Route::get('/admin/masuk', [AuthController::class, 'showAdminLogin'])->name('admin.login');
Route::post('/admin/masuk', [AuthController::class, 'loginAdmin'])->middleware('throttle:10,1')->name('admin.login.store');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.store');
Route::get('/verifikasi-email/{id}/{hash}', [AuthController::class, 'verifyEmail'])
    ->middleware('signed')->name('verification.verify');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Lupa / reset kata sandi (REQ-F-05) — nama rute password.reset dipakai
// notifikasi email untuk menyusun tautan reset.
Route::get('/lupa-kata-sandi', [AuthController::class, 'showForgotPassword'])->name('password.request');
Route::post('/lupa-kata-sandi', [AuthController::class, 'sendResetLink'])->middleware('throttle:10,1')->name('password.email');
Route::get('/atur-ulang-kata-sandi/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
Route::post('/atur-ulang-kata-sandi', [AuthController::class, 'resetPassword'])->name('password.update');

// Tautan berbagi publik (tanpa login)
Route::middleware('throttle:30,1')->group(function () {
    Route::get('/s/{token}', [PublicShareController::class, 'show'])->name('share.show');
    Route::post('/s/{token}', [PublicShareController::class, 'unlock'])->name('share.unlock');
    Route::get('/s/{token}/download', [PublicShareController::class, 'download'])->name('share.download');
    Route::get('/s/{token}/zip', [PublicShareController::class, 'downloadAll'])->name('share.zip');
    Route::get('/s/{token}/file/{file}', [PublicShareController::class, 'downloadFile'])->name('share.file');
});

Route::middleware('auth')->group(function () {
    // Halaman pengguna (RBAC: user)
    Route::middleware(EnsureRole::class . ':user')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/files', [FileController::class, 'index'])->name('files.index');
        Route::get('/recent', [FileController::class, 'recent'])->name('files.recent');
        Route::get('/downloads', [FileController::class, 'downloads'])->name('files.downloads');
        Route::get('/shared', [ShareController::class, 'index'])->name('shares.index');
        Route::get('/activity', [ActivityController::class, 'index'])->name('activity.index');
        Route::get('/penyimpanan', [StorageController::class, 'index'])->name('storage.index');
        Route::get('/trash', [TrashController::class, 'index'])->name('trash.index');
    });

    // Administrator (RBAC: admin)
    Route::get('/admin', [AdminController::class, 'index'])
        ->middleware(EnsureRole::class . ':admin')
        ->name('admin');
    Route::get('/admin/live', [AdminController::class, 'live'])
        ->middleware(EnsureRole::class . ':admin')
        ->name('admin.live');
    Route::post('/admin/admins', [AdminController::class, 'storeAdmin'])
        ->middleware(EnsureRole::class . ':admin')
        ->name('admin.admins.store');
    Route::patch('/admin/users/{user}', [AdminController::class, 'updateUser'])
        ->middleware(EnsureRole::class . ':admin')
        ->name('admin.users.update');
    Route::delete('/admin/users/{user}', [AdminController::class, 'destroyUser'])
        ->middleware(EnsureRole::class . ':admin')
        ->name('admin.users.destroy');
    Route::get('/admin/laporan/sistem', [AdminReportController::class, 'sistem'])
        ->middleware(EnsureRole::class . ':admin')
        ->name('admin.laporan.sistem');
    Route::get('/admin/laporan/penyimpanan', [AdminReportController::class, 'penyimpanan'])
        ->middleware(EnsureRole::class . ':admin')
        ->name('admin.laporan.penyimpanan');
    Route::get('/admin/laporan/audit', [AdminReportController::class, 'audit'])
        ->middleware(EnsureRole::class . ':admin')
        ->name('admin.laporan.audit');

    // Profil akun (dipakai bersama: user & admin)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/avatar', [ProfileController::class, 'updateAvatar'])->name('profile.avatar');
    Route::delete('/profile/avatar', [ProfileController::class, 'destroyAvatar'])->name('profile.avatar.destroy');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // Penayang foto profil dari disk public (lewat route agar tampil juga di artisan serve Windows)
    Route::get('/avatars/{file}', function (string $file) {
        $path = \Illuminate\Support\Facades\Storage::disk('public')->path('avatars/' . $file);
        abort_unless(is_file($path), 404);

        return response()->file($path);
    })->where('file', '[A-Za-z0-9._-]+')->name('avatars.show');

    // Resumable chunk upload
    Route::post('/upload/init', [UploadController::class, 'init'])->name('upload.init');
    Route::get('/upload/{session}', [UploadController::class, 'status'])->name('upload.status');
    Route::post('/upload/{session}/chunk', [UploadController::class, 'chunk'])->name('upload.chunk');
    Route::post('/upload/{session}/complete', [UploadController::class, 'complete'])->name('upload.complete');
    Route::delete('/upload/{session}', [UploadController::class, 'cancel'])->name('upload.cancel');

    // File
    Route::get('/files/{file}/download', [FileController::class, 'download'])->name('files.download');
    Route::get('/files/{file}/preview', [FileController::class, 'preview'])->name('files.preview');
    Route::patch('/files/{file}', [FileController::class, 'rename'])->name('files.rename');
    Route::post('/files/{file}/move', [FileController::class, 'move'])->name('files.move');
    Route::delete('/files/{file}', [FileController::class, 'destroy'])->name('files.destroy');
    Route::post('/files/{file}/share', [ShareController::class, 'store'])->name('files.share');

    // Folder
    Route::post('/folders', [FolderController::class, 'store'])->name('folders.store');
    Route::patch('/folders/{folder}', [FolderController::class, 'rename'])->name('folders.rename');
    Route::delete('/folders/{folder}', [FolderController::class, 'destroy'])->name('folders.destroy');
    Route::get('/folders/{folder}/download', [FolderController::class, 'download'])->name('folders.download');
    Route::post('/folders/{folder}/move', [FolderController::class, 'move'])->name('folders.move');
    Route::post('/folders/{folder}/share', [ShareController::class, 'storeFolder'])->name('folders.share');

    // Tautan berbagi & sampah
    Route::delete('/shares/{share}', [ShareController::class, 'destroy'])->name('shares.destroy');
    Route::delete('/shares/{share}/purge', [ShareController::class, 'purge'])->name('shares.purge');
    Route::post('/downloads/check', [DownloadController::class, 'check'])->name('downloads.check');
    Route::post('/downloads/record', [DownloadController::class, 'store'])->name('downloads.store');
    Route::delete('/downloads/{record}', [DownloadController::class, 'destroy'])->name('downloads.destroy');
    Route::post('/trash/{id}/restore', [TrashController::class, 'restore'])->name('trash.restore');
    Route::delete('/trash/{id}', [TrashController::class, 'purge'])->name('trash.purge');
    Route::delete('/trash', [TrashController::class, 'empty'])->name('trash.empty');
});
