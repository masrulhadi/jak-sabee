<?php

use App\Http\Controllers\Admin\AirlineController;
use App\Http\Controllers\Admin\AirportController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FlightController as AdminFlightController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\FlightController;
use App\Http\Controllers\LiveFlightController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Middleware\AdminMiddleware;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// ===== Publik =====
// Landing page (hero + penjelasan produk + CTA). User yang sudah login
// langsung diarahkan ke beranda pencarian.
Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('flights.index')
        : view('welcome');
})->name('landing');

// Beranda: pencarian penerbangan (one-way domestik).
Route::get('/beranda', [FlightController::class, 'index'])->name('flights.index');
Route::get('/flights', [FlightController::class, 'search'])->name('flights.search');

// Peta live keberangkatan (publik, read-only).
Route::get('/peta', [LiveFlightController::class, 'page'])->name('flights.map');
Route::get('/peta/live', [LiveFlightController::class, 'positions'])
    ->middleware('throttle:60,1')
    ->name('flights.live');

// Redirect login/register sukses ke beranda pencarian tiket.
Route::get('/dashboard', function () {
    return redirect()->route('flights.index');
})->middleware(['auth', 'verified'])->name('dashboard');

// ===== Customer (wajib login) =====
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/booking/{flight}', [BookingController::class, 'create'])->name('bookings.create');
    Route::post('/booking/{flight}', [BookingController::class, 'store'])->name('bookings.store');
    Route::get('/my-bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::get('/booking/{booking}/ticket', [BookingController::class, 'ticket'])->name('bookings.ticket');
    Route::post('/booking/{booking}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');

    Route::get('/payment/{booking}', [PaymentController::class, 'show'])->name('payments.show');
    Route::post('/payment/{booking}/method', [PaymentController::class, 'method'])->name('payments.method');
    Route::get('/payment/{booking}/instruction', [PaymentController::class, 'instruction'])->name('payments.instruction');
    Route::post('/payment/{booking}/success', [PaymentController::class, 'success'])->name('payments.success');
    Route::post('/payment/{booking}/failure', [PaymentController::class, 'failure'])->name('payments.failure');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ===== Admin =====
Route::middleware(['auth', AdminMiddleware::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');

    Route::resource('airports', AirportController::class);
    Route::resource('airlines', AirlineController::class);
    Route::resource('flights', AdminFlightController::class);

    Route::get('/flights/{flight}/manifest', [AdminFlightController::class, 'manifest'])->name('flights.manifest');
    Route::patch('/flights/{flight}/status', [AdminFlightController::class, 'updateStatus'])->name('flights.status');
});

require __DIR__.'/auth.php';
