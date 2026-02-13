<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TripController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\Admin\CompanyController;
use App\Http\Controllers\Admin\BusController;
use App\Http\Controllers\Admin\RouteController;
use App\Http\Controllers\Admin\TripController as AdminTripController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\MyBookingController;
use App\Http\Controllers\CompanyBusController;
use App\Http\Controllers\CompanyTripController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});



// Passenger Side

Route::get('/', [TripController::class, 'index'])->name('trips.search');

Route::get('/trips/{trip}', [TripController::class, 'show'])->name('trips.show');
Route::post('/trips/{trip}/book', [BookingController::class, 'store'])
    ->middleware('auth')
    ->name('trips.book');

// Admin Side
Route::prefix('admin')->group(function () {

    Route::resource('companies', CompanyController::class)->only(['index','create','store']);
    Route::resource('buses', BusController::class)->only(['index','create','store']);
    Route::resource('routes', RouteController::class)->only(['index','create','store']);
    Route::resource('trips', AdminTripController::class)->only(['index','create','store']);

});


Route::get('/bookings/{booking}/pay', [PaymentController::class, 'show'])
    ->middleware('auth')
    ->name('bookings.pay');

Route::post('/bookings/{booking}/pay', [PaymentController::class, 'process'])
    ->middleware('auth')
    ->name('bookings.process');

Route::get('/ticket/{code}', [PaymentController::class, 'ticket'])
    ->name('ticket.show');


Route::get('/my-bookings', [MyBookingController::class, 'index'])
    ->middleware('auth')
    ->name('my.bookings');

Route::get('/my-bookings/{booking}', [MyBookingController::class, 'show'])
    ->middleware('auth')
    ->name('my.bookings.show');
    
Route::prefix('company')
  ->middleware(['auth','company'])
  ->name('company.')
  ->group(function () {
      Route::resource('buses', CompanyBusController::class)->only(['index','create','store']);
      Route::resource('trips', CompanyTripController::class)->only(['index','create','store']);
  });

    
require __DIR__.'/auth.php';
