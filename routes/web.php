<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HotelController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\HotelController as AdminHotelController;
use App\Http\Controllers\Admin\LocationController as AdminLocationController;
use App\Http\Controllers\Admin\RoomController as AdminRoomController;
use App\Http\Controllers\Admin\PackageController as AdminPackageController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Frontend\PackageController as FrontendPackageController;


/*
|--------------------------------------------------------------------------
| Public / Frontend Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('frontend.home');
Route::get('/hotel/{id}', [HotelController::class, 'show'])->name('hotel.details');
Route::get('/hotel/book/{id}', [HotelController::class, 'book'])->name('hotel.book');
Route::get('/search', [HomeController::class, 'search'])->name('search.hotels');
Route::get('/hotel/{id}', [HomeController::class, 'hotelDetails'])->name('hotel.details');

// Public hotel browsing
Route::get('/hotels', [HotelController::class, 'index'])->name('hotels');
Route::get('/hotels/{hotel}', [HotelController::class,'show'])->name('hotels.show');
Route::get('/packages', [FrontendPackageController::class, 'index'])->name('packages.index');
Route::get('/packages/{id}/book', [BookingController::class, 'create'])->name('packages.book');



// Auth routes (Breeze)
require __DIR__ . '/auth.php';




/*
|--------------------------------------------------------------------------
| Authenticated user routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function(){
    // booking flow
    Route::get('/booking/create/{room}', [BookingController::class,'create'])->name('bookings.create');
    Route::get('/booking', [BookingController::class, 'index'])->name('booking.index');
    Route::post('/booking/store', [BookingController::class,'store'])->name('bookings.store');


    // optional: profile routes (if you created ProfileController via Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/packages/{id}/book', [BookingController::class, 'create'])->name('packages.book');
    Route::post('/bookings/store', [BookingController::class, 'store'])->name('bookings.store');
});

/*
|--------------------------------------------------------------------------
| Admin routes (protected by 'role:admin' middleware)
| - Make sure you configured Spatie & registered the 'role' alias as middleware.
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware(['auth','role:admin'])->group(function(){
    Route::get('/dashboard', function () {
        return view('admin.dashboard'); // new file you will create
    })->name('dashboard');

    Route::resource('locations', AdminLocationController::class);
    Route::resource('hotels', AdminHotelController::class);
    Route::resource('rooms', AdminRoomController::class);
    Route::resource('packages', AdminPackageController::class);
    Route::resource('bookings', AdminBookingController::class)->only(['index','show','update']);
    Route::resource('payments', AdminPaymentController::class)->only(['index','show']);
});
