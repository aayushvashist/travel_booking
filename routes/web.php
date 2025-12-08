<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserAuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\HotelController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\Frontend\PackageController as FrontendPackageController;

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\HotelController as AdminHotelController;
use App\Http\Controllers\Admin\LocationController as AdminLocationController;
use App\Http\Controllers\Admin\RoomController as AdminRoomController;
use App\Http\Controllers\Admin\PackageController as AdminPackageController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
// use App\Http\Controllers\Auth\AdminLoginController;



/*
|--------------------------------------------------------------------------
| Public / Frontend Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('frontend.home');
Route::get('/search', [HomeController::class, 'search'])->name('search.hotels');

// Hotels
Route::get('/hotels', [HotelController::class, 'index'])->name('hotels');
Route::get('/hotel/{id}', [HotelController::class, 'show'])->name('hotel.details');


// Packages (browse only)
Route::get('/packages', [FrontendPackageController::class, 'index'])->name('packages.index');

// (Book package requires login — moved below)
require __DIR__.'/auth.php';


Route::get('/login', [UserAuthController::class, 'login'])->name('user.login');
Route::post('/login', [UserAuthController::class, 'loginPost'])->name('user.login.post');

Route::get('/register', [UserAuthController::class, 'register'])->name('user.register');
Route::post('/register', [UserAuthController::class, 'registerPost'])->name('user.register.post');

Route::get('/logout', [UserAuthController::class, 'logout'])->name('user.logout');



/*
|--------------------------------------------------------------------------
| Authenticated User Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

     // show hotel booking form (prefilled)
    Route::get('/hotel/{id}/book', [App\Http\Controllers\BookingController::class, 'createHotelBooking'])->name('hotel.book');

    // store booking
    Route::post('/hotel/book', [App\Http\Controllers\BookingController::class, 'store'])->name('bookings.store');

    // user bookings
    Route::get('/my-bookings', [App\Http\Controllers\BookingController::class, 'myBookings'])->name('user.bookings');

});



/*
|--------------------------------------------------------------------------
| Admin Panel (AdminLTE)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('locations', AdminLocationController::class);
    Route::resource('hotels', AdminHotelController::class);
    Route::resource('rooms', AdminRoomController::class);
    Route::resource('packages', AdminPackageController::class);
    Route::resource('bookings', AdminBookingController::class)->only(['index','show','update']);
    Route::resource('payments', AdminPaymentController::class)->only(['index','show']);
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
