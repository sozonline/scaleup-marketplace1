<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\FranchiseController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\Franchisor\DashboardController as FranchisorDashboard;
use App\Http\Controllers\Franchisor\FranchiseController as FranchisorFranchise;
use App\Http\Controllers\Franchisor\SupportController as FranchisorSupport;
use App\Http\Controllers\Investor\DashboardController as InvestorDashboard;
use App\Http\Controllers\Investor\ApplicationController as InvestorApplication;
use App\Http\Controllers\Investor\QuestionController as InvestorQuestion;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\FranchiseController as AdminFranchise;
use App\Http\Controllers\Admin\BannerController as AdminBanner;
use App\Http\Controllers\Admin\UserController as AdminUser;
use App\Http\Controllers\Admin\ServicePackageController as AdminServicePackage;
use App\Http\Controllers\Moderator\FranchiseController as ModeratorFranchise;
use App\Http\Controllers\Moderator\SupportController as ModeratorSupport;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

// Страницы
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/marketplace', [PageController::class, 'marketplace'])->name('marketplace');
Route::get('/services', [PageController::class, 'services'])->name('services');
Route::get('/contacts', [PageController::class, 'contacts'])->name('contacts');

// Франшизы
Route::get('/franchises', [FranchiseController::class, 'index'])->name('franchises.index');
Route::get('/franchises/{slug}', [FranchiseController::class, 'show'])->name('franchises.show');
Route::post('/franchises/{id}/like', [FranchiseController::class, 'like'])->name('franchises.like')->middleware('auth');
Route::post('/franchises/{id}/click', [FranchiseController::class, 'click'])->name('franchises.click');

// Авторизация (Laravel Breeze)
require __DIR__.'/auth.php';

// Личный кабинет франчайзера
Route::middleware(['auth', 'role:franchisor'])->prefix('franchisor')->name('franchisor.')->group(function () {
    Route::get('/dashboard', [FranchisorDashboard::class, 'index'])->name('dashboard');
    Route::get('/analytics/{id}', [FranchisorDashboard::class, 'analytics'])->name('analytics');
    
    Route::resource('franchises', FranchisorFranchise::class);
    Route::post('/franchises/{id}/documents', [FranchisorFranchise::class, 'uploadDocument'])->name('franchises.upload-document');
    
    Route::get('/support', [FranchisorSupport::class, 'index'])->name('support.index');
    Route::get('/support/create', [FranchisorSupport::class, 'create'])->name('support.create');
    Route::post('/support', [FranchisorSupport::class, 'store'])->name('support.store');
});

// Личный кабинет инвестора
Route::middleware(['auth', 'role:user'])->prefix('investor')->name('investor.')->group(function () {
    Route::get('/dashboard', [InvestorDashboard::class, 'index'])->name('dashboard');
    
    Route::post('/applications/{id}', [InvestorApplication::class, 'store'])->name('applications.store');
    Route::post('/questions/{id}', [InvestorQuestion::class, 'store'])->name('questions.store');
});

// Админ-панель
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');
    
    Route::get('/franchises', [AdminFranchise::class, 'index'])->name('franchises.index');
    Route::get('/franchises/{id}', [AdminFranchise::class, 'show'])->name('franchises.show');
    Route::post('/franchises/{id}/approve', [AdminFranchise::class, 'approve'])->name('franchises.approve');
    Route::post('/franchises/{id}/reject', [AdminFranchise::class, 'reject'])->name('franchises.reject');
    Route::post('/franchises/{id}/verified', [AdminFranchise::class, 'setVerified'])->name('franchises.set-verified');
    Route::post('/franchises/{id}/developed', [AdminFranchise::class, 'setDeveloped'])->name('franchises.set-developed');
    Route::post('/franchises/{id}/recommended', [AdminFranchise::class, 'setRecommended'])->name('franchises.set-recommended');
    
    Route::resource('banners', AdminBanner::class);
    Route::resource('users', AdminUser::class)->only(['index', 'show']);
    Route::post('/users/{id}/role', [AdminUser::class, 'assignRole'])->name('users.assign-role');
    Route::resource('service-packages', AdminServicePackage::class);
});

// Модератор
Route::middleware(['auth', 'role:moderator'])->prefix('moderator')->name('moderator.')->group(function () {
    Route::get('/franchises', [ModeratorFranchise::class, 'index'])->name('franchises.index');
    Route::get('/franchises/{id}', [ModeratorFranchise::class, 'show'])->name('franchises.show');
    Route::post('/franchises/{id}/approve', [ModeratorFranchise::class, 'approve'])->name('franchises.approve');
    Route::post('/franchises/{id}/reject', [ModeratorFranchise::class, 'reject'])->name('franchises.reject');
    Route::post('/franchises/{id}/verified', [ModeratorFranchise::class, 'setVerified'])->name('franchises.set-verified');
    Route::post('/franchises/{id}/developed', [ModeratorFranchise::class, 'setDeveloped'])->name('franchises.set-developed');
    
    Route::get('/support', [ModeratorSupport::class, 'index'])->name('support.index');
    Route::get('/support/{id}', [ModeratorSupport::class, 'show'])->name('support.show');
    Route::post('/support/{id}/status', [ModeratorSupport::class, 'updateStatus'])->name('support.update-status');
});

