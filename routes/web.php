<?php

use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\AdminAuthController;
use App\Http\Controllers\Web\AdminAppointmentsController;
use App\Http\Controllers\Web\AdminDashboardController;
use App\Http\Controllers\Web\AdminLeaveController;
use App\Http\Controllers\Web\BookingController;
use App\Http\Controllers\Web\PageController;
use App\Http\Controllers\Web\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'landing'])->name('landing');
Route::get('/home', [PageController::class, 'home'])->name('home');

Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/newsletter/subscribe', [PageController::class, 'newsletterSubscribe'])->name('newsletter.subscribe');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.store');

Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

Route::middleware('admin')->group(function () {
    Route::get('/admin', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/appointments', [AdminAppointmentsController::class, 'index'])->name('admin.appointments.index');
    Route::post('/admin/appointments/{appointment}/complete', [AdminDashboardController::class, 'complete'])->name('admin.appointments.complete');

    Route::get('/admin/leave', [AdminLeaveController::class, 'index'])->name('admin.leave.index');
    Route::post('/admin/leave/toggle', [AdminLeaveController::class, 'toggle'])->name('admin.leave.toggle');
});

Route::get('/booking/doctors', [BookingController::class, 'doctors'])->name('booking.doctors');
Route::get('/booking/doctors/{doctor}/datetime', [BookingController::class, 'dateTime'])->name('booking.datetime');

Route::middleware('auth')->group(function () {
    Route::post('/booking/book', [BookingController::class, 'book'])->name('booking.book');
    Route::post('/booking/preview', [BookingController::class, 'preview'])->name('booking.preview');
    Route::post('/booking/confirm', [BookingController::class, 'confirm'])->name('booking.confirm');

    Route::get('/appointments', [BookingController::class, 'appointments'])->name('appointments.index');
    Route::post('/appointments/{appointment}/cancel', [BookingController::class, 'cancel'])->name('appointments.cancel');
    Route::delete('/appointments/{appointment}', [BookingController::class, 'destroy'])->name('appointments.destroy');

    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
