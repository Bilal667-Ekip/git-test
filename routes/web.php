<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\TicketController;

// Accueil (page principale)
Route::get('/', [EventController::class, 'index'])->name('events.index');

// Authentification
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Événements
Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/events/{id}', [EventController::class, 'show'])->name('events.show');

// Création d'événement (organisateur uniquement)
Route::middleware(['auth'])->group(function () {
    Route::get('/create', [EventController::class, 'create'])->name('events.create');
    // Route for storing a newly created event
    Route::post('/create', [EventController::class, 'store'])->name('events.create');


    Route::post('/events/{id}/buy', [TicketController::class, 'buy'])->name('tickets.buy');
});

// Admin routes
Route::prefix('admin')->middleware(['auth','is_admin'])->group(function () {
    Route::get('/', [App\Http\Controllers\Admin\AdminController::class, 'index'])->name('admin.index');
    Route::resource('events', App\Http\Controllers\Admin\AdminEventController::class)->except(['show']);
    Route::get('users', [App\Http\Controllers\Admin\AdminController::class, 'users'])->name('admin.users');
    Route::get('tickets', [App\Http\Controllers\Admin\AdminController::class, 'tickets'])->name('admin.tickets');
    Route::get('payments', [App\Http\Controllers\Admin\AdminController::class, 'payments'])->name('admin.payments');
});

