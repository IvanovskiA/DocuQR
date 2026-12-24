<?php

use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/locale/{locale}', [LocaleController::class, 'update'])->name('locale.update');

Route::middleware('guest')->group(function () {
    Route::get('/', [LoginController::class, 'create']);
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:5,1');
});

Route::view('/coming_soon', 'gentelella.coming_soon')->name('gentelella.coming_soon');
Route::view('/forgot_password', 'auth.forgot_password')->name('gentelella.forgot_password');
Route::post('/forgot_password', [ForgotPasswordController::class, 'store']);
Route::get('/reset_password/{token}', [ResetPasswordController::class, 'create']);
Route::post('/reset_password', [ResetPasswordController::class, 'store']);
Route::view('/landing', 'gentelella.landing')->name('gentelella.landing');
Route::view('/maintenance', 'gentelella.maintenance')->name('gentelella.maintenance');
Route::view('/offline', 'gentelella.offline')->name('gentelella.offline');
Route::view('/page_403', 'gentelella.page_403')->name('gentelella.page_403');
Route::view('/page_404', 'gentelella.page_404')->name('gentelella.page_404');
Route::view('/page_500', 'gentelella.page_500')->name('gentelella.page_500');
Route::view('/verify_2fa', 'auth.verify_2fa')->name('gentelella.verify_2fa');

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    Route::view('/calendar', 'gentelella.calendar')->name('gentelella.calendar');
    Route::redirect('/chartjs', '/dashboard');
    Route::view('/chat', 'gentelella.chat')->name('gentelella.chat');
    Route::view('/e_commerce', 'gentelella.e_commerce')->name('gentelella.e_commerce');
    Route::redirect('/echarts', '/dashboard');
    Route::view('/faq', 'gentelella.faq')->name('gentelella.faq');
    Route::view('/file_manager', 'gentelella.file_manager')->name('gentelella.file_manager');
    Route::view('/form', 'gentelella.form')->name('gentelella.form');
    Route::view('/form_advanced', 'gentelella.form_advanced')->name('gentelella.form_advanced');
    Route::view('/form_upload', 'gentelella.form_upload')->name('gentelella.form_upload');
    Route::view('/form_validation', 'gentelella.form_validation')->name('gentelella.form_validation');
    Route::view('/form_wizards', 'gentelella.form_wizards')->name('gentelella.form_wizards');
    Route::view('/inbox', 'gentelella.inbox')->name('gentelella.inbox');
    Route::get('/dashboard', [DashboardController::class, 'overview'])->name('gentelella.index');
    Route::redirect('/index2', '/dashboard');
    Route::redirect('/index3', '/dashboard');
    Route::redirect('/index4', '/dashboard');
    Route::view('/kanban', 'gentelella.kanban')->name('gentelella.kanban');
    Route::redirect('/other_charts', '/dashboard');
    Route::view('/pricing_tables', 'gentelella.pricing_tables')->name('gentelella.pricing_tables');
    Route::view('/product_detail', 'gentelella.product_detail')->name('gentelella.product_detail');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('gentelella.profile');
    Route::post('/profile', [ProfileController::class, 'update'])->name('gentelella.profile.update');
    Route::view('/settings', 'gentelella.settings')->name('gentelella.settings');
    Route::view('/tables', 'gentelella.tables')->name('gentelella.tables');

    Route::middleware('admin')->group(function () {
        Route::get('/user_management', [UserController::class, 'index'])->name('gentelella.user_management');
        Route::post('/user_management', [UserController::class, 'store'])->name('gentelella.user_management.store');
        Route::put('/user_management/{user}', [UserController::class, 'update'])->name('gentelella.user_management.update');
        Route::delete('/user_management/{user}', [UserController::class, 'destroy'])->name('gentelella.user_management.destroy');
    });
});
