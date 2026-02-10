<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfilePhotoController;
use App\Http\Controllers\RestaurantController;
use App\Http\Controllers\RestaurateurController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\AvailabilityController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\BookingNotificationController;
use App\Http\Controllers\AdminDashboardController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/Register', [RegisteredUserController::class, 'create'])->name('register.form');
Route::post('/Register', [RegisteredUserController::class, 'store'])->name('register');


Route::get('/Login', [AuthenticatedSessionController::class, 'create'])->name('login.form');
Route::post('/Login', [AuthenticatedSessionController::class, 'store'])->name('login');

Route::get('/profile', [UserController::class, 'profile'])->name('client.profile');


Route::patch('/profile/avatar', [ProfilePhotoController::class, 'update'])->middleware(['auth'])->name('profile.avatar.update');

Route::any('/Explore', [RestaurantController::class, 'index'])->name('show.restaurants');
Route::get('/Explore/{id}', [RestaurantController::class, 'show'])->name('show.restaurant');

Route::get('/Restaurateur/Dashboard', [RestaurateurController::class, 'index'])->name('restaurateur.dashboard')->middleware(['auth', 'role:restaurateur']);
Route::get('/Restaurateur/Add/Restaurant', [RestaurantController::class, 'create'])->name('restaurant.add')->middleware(['auth', 'role:restaurateur']);
Route::post('/Restaurateur/Add/Restaurant', [RestaurantController::class, 'store'])->name('restaurant.create')->middleware(['auth', 'role:restaurateur']);
Route::get('/Restaurateur/Edit/Restaurant/{id}', [RestaurantController::class, 'edit'])->name('restaurant.edit')->middleware(['auth', 'role:restaurateur']);
Route::post('/Restaurateur/Edit/Restaurant/{id}', [RestaurantController::class, 'update'])->name('restaurant.update')->middleware(['auth', 'role:restaurateur']);
Route::get('/Restaurateur/delete/Restaurant/{id}', [RestaurantController::class, 'destroy'])->name('restaurant.delete')->middleware(['auth', 'role:restaurateur']);
Route::get('/Restaurateur/add/menu/{id}', [MenuController::class, 'create'])->name('menu.create')->middleware(['auth', 'role:restaurateur']);
Route::post('/Restaurateur/add/menu/{id}', [MenuController::class, 'store'])->name('menu.store')->middleware(['auth', 'role:restaurateur']);
Route::get('/Restaurateur/Bookings', [BookingNotificationController::class, 'index'])->name('restaurateur.bookings')->middleware(['auth', 'role:restaurateur']);
Route::get('/Restaurateur/Availability', [AvailabilityController::class, 'index'])->name('restaurateur.availability')->middleware(['auth', 'role:restaurateur']);
Route::post('/Restaurateur/Availability/Hours', [AvailabilityController::class, 'storeHours'])->name('restaurateur.availability.hours.store')->middleware(['auth', 'role:restaurateur']);
Route::post('/Restaurateur/Availability/Closures', [AvailabilityController::class, 'storeClosure'])->name('restaurateur.availability.closures.store')->middleware(['auth', 'role:restaurateur']);
Route::post('/Restaurateur/Availability/Slots/{slot}/close', [AvailabilityController::class, 'closeSlot'])->name('restaurateur.availability.slots.close')->middleware(['auth', 'role:restaurateur']);

Route::get('/Reservation/Create/{restaurant}', [ReservationController::class, 'create'])->name("reservation.create")->middleware(['auth', 'role:client']);
Route::post('/Reservation/Create/{restaurant}', [ReservationController::class, 'store'])->name("reservation.store")->middleware(['auth', 'role:client']);
Route::get('/Reservation/Availability/{restaurant}', [ReservationController::class, 'availability'])->name('reservation.availability')->middleware(['auth', 'role:client']);
Route::get('/Reservation/Payment/{reservation}', [PaymentController::class, 'show'])->name('reservation.payment')->middleware(['auth', 'role:client']);
Route::post('/Reservation/Payment/{reservation}/checkout', [PaymentController::class, 'checkout'])->name('reservation.payment.checkout')->middleware(['auth', 'role:client']);
Route::get('/Reservation/Payment/{reservation}/success', [PaymentController::class, 'success'])->name('reservation.payment.success')->middleware(['auth', 'role:client']);
Route::get('/Reservation/Payment/{reservation}/cancel', [PaymentController::class, 'cancel'])->name('reservation.payment.cancel')->middleware(['auth', 'role:client']);

Route::get('/dashboard', function () {
    $user = Auth::user();

    if ($user?->hasRole('admin')) {
        return redirect()->route('admin.dashboard');
    }

    if ($user?->hasRole('restaurateur')) {
        return redirect()->route('restaurateur.dashboard');
    }

    if ($user?->hasRole('client')) {
        return redirect()->route('client.profile');
    }

    return redirect()->route('show.restaurants');
})->middleware(['auth'])->name('dashboard');

Route::get('/Admin/Dashboard', [AdminDashboardController::class, 'index'])
    ->name('admin.dashboard')
    ->middleware(['auth', 'role:admin']);

Route::get('/Client/Reservations', [ReservationController::class, 'myReservations'])
    ->name('client.reservations')
    ->middleware(['auth', 'role:client']);

Route::get('/Logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
