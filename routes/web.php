<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DesignStudioController;
use App\Http\Controllers\CodeSandboxController;
use App\Http\Controllers\ImageGeneratorController;
use App\Http\Controllers\VideoGeneratorController;
use App\Http\Controllers\FilesController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WelcomeController;

// Landing Page (Halaman Utama)
Route::get('/', [WelcomeController::class, 'index'])->name('welcome');

// Dashboard (Setelah Login)
Route::get('/dash', [DashboardController::class, 'index'])->name('dashboard');

// Premium Features
Route::get('/design-studio', [DesignStudioController::class, 'index'])->name('design.studio');
Route::get('/code-sandbox', [CodeSandboxController::class, 'index'])->name('code.sandbox');
Route::get('/image-generator', [ImageGeneratorController::class, 'index'])->name('image.generator');

// PRO Feature
Route::get('/video-generator', [VideoGeneratorController::class, 'index'])->name('video.generator');

// Files (FREE)
Route::get('/files', [FilesController::class, 'index'])->name('files');

// Profile & Settings (menggunakan controller tunggal)
Route::get('/profile', [UserController::class, 'profile'])->name('profile');
Route::get('/settings', [UserController::class, 'settings'])->name('settings');