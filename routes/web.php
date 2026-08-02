<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ConsultationController;
use App\Http\Controllers\EducationController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\Admin\SymptomController;
use App\Http\Controllers\Admin\RuleController;
use App\Http\Controllers\ChatbotController;
use Illuminate\Support\Facades\Route;

// Chatbot AI Route
Route::post('/chatbot/chat', [ChatbotController::class, 'chat'])->name('chatbot.chat');

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('auth.login');
Route::post('/login', [AuthController::class, 'login'])->name('auth.login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('auth.register');
Route::post('/register', [AuthController::class, 'register'])->name('auth.register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('auth.logout');

// Landing Page / Beranda
Route::get('/', [HomeController::class, 'index'])->name('home');

// Halaman Konsultasi (Step-by-step Wizard)
Route::prefix('konsultasi')->name('consultation.')->middleware('auth')->group(function () {
    Route::get('/', [ConsultationController::class, 'index'])->name('index');
    Route::get('/step/{step}', [ConsultationController::class, 'step'])->name('step');
    Route::post('/step/{step}', [ConsultationController::class, 'processStep'])->name('process');
    Route::get('/hasil/{id}', [ConsultationController::class, 'result'])->name('result');
    Route::get('/riwayat', [ConsultationController::class, 'history'])->name('history');
    Route::post('/analyze', [ConsultationController::class, 'analyze'])->name('analyze');
    Route::get('/download/{id}', [ConsultationController::class, 'downloadPdf'])->name('download');
});

// Halaman Edukasi
Route::prefix('edukasi')->name('education.')->group(function () {
    Route::get('/', [EducationController::class, 'index'])->name('index');
    Route::get('/pencegahan', [EducationController::class, 'prevention'])->name('prevention');
    Route::get('/gejala', [EducationController::class, 'symptoms'])->name('symptoms');
    Route::get('/faq', [EducationController::class, 'faq'])->name('faq');
});

// Halaman Tentang
Route::get('/tentang', [AboutController::class, 'index'])->name('about');

// Profile Routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [\App\Http\Controllers\ProfileController::class, 'show'])->name('profile.show');
    Route::post('/profile', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
});

// Admin Routes
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/konsultasi', [AdminDashboardController::class, 'consultations'])->name('consultations');
    Route::get('/users', [AdminDashboardController::class, 'users'])->name('users');
    Route::get('/laporan', [AdminDashboardController::class, 'reports'])->name('reports');
    
    // Knowledge Management
    Route::resource('symptoms', SymptomController::class);
    Route::resource('rules', RuleController::class);

    Route::get('/pengaturan', function () {
        return view('admin.settings');
    })->name('settings');
});