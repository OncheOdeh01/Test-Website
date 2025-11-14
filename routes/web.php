<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserFormController;

// 🔐 Authentication Routes
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// 🧭 Protected Routes (requires login)
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', fn() => view('dashboard'))->name('dashboard');

    // 🧍‍♂️ User Form CRUD Routes
    Route::get('/user_forms', [UserFormController::class, 'index'])->name('user_forms.index');
    Route::get('/user_forms/create', [UserFormController::class, 'create'])->name('user_forms.create');
    Route::post('/user_forms', [UserFormController::class, 'store'])->name('user_forms.store');
    Route::get('/user_forms/{userForm}', [UserFormController::class, 'show'])->name('user_forms.show');
    Route::get('/user_forms/{userForm}/edit', [UserFormController::class, 'edit'])->name('user_forms.edit');
    Route::put('/user_forms/{userForm}', [UserFormController::class, 'update'])->name('user_forms.update');
    Route::delete('/user_forms/{userForm}', [UserFormController::class, 'destroy'])->name('user_forms.destroy');

    // Optional static pages
    Route::view('/settings', 'settings')->name('settings');
    Route::view('/contacts', 'contacts')->name('contacts');
});
