<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;

Route::get('/', function () {
    return view('home');
});

// Auth Routes
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard Route (No authentication required - direct access)
Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

// Admin Routes
Route::get('/admin', [App\Http\Controllers\AdminController::class, 'index'])->name('admin.dashboard');
Route::get('/admin/user/{id}', [App\Http\Controllers\AdminController::class, 'showUser'])->name('admin.user.show');
Route::delete('/admin/user/{id}', [App\Http\Controllers\AdminController::class, 'deleteUser'])->name('admin.user.delete');

// Chat History Routes (No auth required for viewing, but will show different data based on auth status)
Route::get('/chat-history', [App\Http\Controllers\ChatHistoryController::class, 'index'])->name('chat-history.index');
Route::get('/chat-history/sessions', [App\Http\Controllers\ChatHistoryController::class, 'sessions'])->name('chat-history.sessions');
Route::get('/chat-history/session/{sessionId}', [App\Http\Controllers\ChatHistoryController::class, 'showSession'])->name('chat-history.show-session');
Route::post('/chat-history', [App\Http\Controllers\ChatHistoryController::class, 'store'])->name('chat-history.store');
Route::delete('/chat-history/session/{sessionId}', [App\Http\Controllers\ChatHistoryController::class, 'deleteSession'])->name('chat-history.delete-session');
Route::delete('/chat-history', [App\Http\Controllers\ChatHistoryController::class, 'clearAll'])->name('chat-history.clear-all');

// Clinic Routes (No authentication required)
Route::get('/clinics', [App\Http\Controllers\ClinicController::class, 'index'])->name('clinics.index');
Route::match(['GET','POST'], '/clinics/search', [App\Http\Controllers\ClinicController::class, 'search'])->name('clinics.search');
Route::get('/clinics/cities', [App\Http\Controllers\ClinicController::class, 'getCities'])->name('clinics.cities');
Route::get('/clinics/districts', [App\Http\Controllers\ClinicController::class, 'getDistricts'])->name('clinics.districts');




