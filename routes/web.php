<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\QrController;
use App\Http\Controllers\UploadController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery.index');
Route::get('/photos/{photo}', [GalleryController::class, 'show'])->name('photos.show');
Route::get('/photos/{photo}/download', [GalleryController::class, 'download'])->name('photos.download');

Route::get('/upload', [UploadController::class, 'create'])->name('upload.create');
Route::post('/upload', [UploadController::class, 'store'])->name('upload.store');

Route::get('/qr', [QrController::class, 'show'])->name('qr.show');
Route::get('/qr/image', [QrController::class, 'image'])->name('qr.image');

// Admin Auth
Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

// Admin Protected Area
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/photos', [AdminController::class, 'photos'])->name('photos.index');
    Route::get('/photos/pending', [AdminController::class, 'pending'])->name('photos.pending');
    Route::post('/photos/{photo}/approve', [AdminController::class, 'approve'])->name('photos.approve');
    Route::post('/photos/{photo}/reject', [AdminController::class, 'reject'])->name('photos.reject');
    Route::post('/photos/{photo}/toggle-featured', [AdminController::class, 'toggleFeatured'])->name('photos.featured');
    Route::delete('/photos/{photo}', [AdminController::class, 'destroy'])->name('photos.destroy');
    
    Route::get('/qrcode', [AdminController::class, 'qrcode'])->name('qrcode');
    Route::post('/qrcode', [AdminController::class, 'updateQrcode'])->name('qrcode.update');
    
    Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
    Route::post('/settings', [AdminController::class, 'updateSettings'])->name('settings.update');
});
