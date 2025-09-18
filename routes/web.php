<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;







    Route::get('/', [HomeController::class, 'index']);


Route::middleware('auth')->group(function () {
    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/dashboard', [UserController::class, 'index'])->name('dashboard');

    Route::get('/admin/dashboard', [UserController::class, 'index'])->name('admin.dashboard');

    Route::get('/admin/view_event', [AdminController::class, 'view_event'])->name('admin.view_event');
Route::post('/admin/add_event', [AdminController::class, 'add_event'])->name('admin.add_event');
    Route::get('/admin/show_event', [AdminController::class, 'show_event'])->name('admin.show_event');
    Route::get('/admin/delete_event/{id}', [AdminController::class, 'delete_event'])->name('admin.delete_event');
    Route::get('/admin/update_event/{id}', [AdminController::class, 'update_event'])->name('admin.update_event');
    Route::post('/admin/update_events/{id}', [AdminController::class, 'update_events'])->name('admin.update_events');

       Route::post('/book_now/{id}', [HomeController::class, 'book_now'])->name('book_now');

Route::get('/booking/confirmation', [HomeController::class, 'bookingConfirmation'])->name('booking.confirmation');
 Route::get('/admin/bookings', [AdminController::class, 'allBookings'])->name('admin.bookings');
});


require __DIR__.'/auth.php';
