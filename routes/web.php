<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminAuthController;

use App\Http\Controllers\EventBookingController;
use App\Http\Controllers\ReservationController;

use App\Http\Controllers\Admin\EventBookingController as AdminEventBookingController;
use App\Http\Controllers\Admin\ReservationController as AdminReservationController;

use App\Http\Middleware\EnsureAdmin;


/* ==========================================
   FRONTEND ROUTES
========================================== */

Route::view('/', 'front.index')
    ->name('home');

Route::view('/about', 'front.about')
    ->name('about');

Route::get(
    '/menu',
    [\App\Http\Controllers\MenuController::class, 'index']
)->name('menu');

Route::view('/experience', 'front.experience', [
    'pageTitle' => 'စားသောက်မှုအတွေ့အကြုံ',
])->name('experience');

Route::view('/event', 'front.event', [
    'pageTitle' => 'သီးသန့်အခမ်းအနား',
])->name('event');

Route::view('/reservation', 'front.reservation', [
    'pageTitle' => 'စားပွဲကြိုတင်မှာယူရန်',
])->name('reservation');

Route::view('/contact', 'front.contact', [
    'pageTitle' => 'ဆက်သွယ်ရန်',
])->name('contact');


/* ==========================================
   CUSTOMER BOOKING SUBMISSIONS
========================================== */

// Event Booking
Route::post('/event', [
    EventBookingController::class,
    'store',
])
->middleware('throttle:5,1')
->name('event.store');


// Table Reservation
Route::post('/reservation', [
    ReservationController::class,
    'store',
])
->middleware('throttle:5,1')
->name('reservation.store');


/* ==========================================
   ADMIN AUTHENTICATION
========================================== */

// Login Page
Route::get('/admin/login', [
    AdminAuthController::class,
    'showLogin',
])->name('admin.login');


// Login Submission
Route::post('/admin/login', [
    AdminAuthController::class,
    'login',
])
->middleware('throttle:5,1')
->name('admin.login.submit');


/* ==========================================
   PROTECTED ADMIN ROUTES
========================================== */

Route::middleware([EnsureAdmin::class])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard
        Route::get('/', [
            AdminController::class,
            'index',
        ])->name('dashboard');


        /* ==================================
           EVENT BOOKINGS
        ================================== */

        // Event Booking List
        Route::get('/event-bookings', [
            AdminEventBookingController::class,
            'index',
        ])->name('event-bookings.index');


        // Confirm or Decline
        Route::patch(
            '/event-bookings/{eventBooking}/status',
            [
                AdminEventBookingController::class,
                'updateStatus',
            ]
        )->name('event-bookings.update-status');


        // Delete Declined Event Booking
        Route::delete(
            '/event-bookings/{eventBooking}',
            [
                AdminEventBookingController::class,
                'destroy',
            ]
        )->name('event-bookings.destroy');


        /* ==================================
           TABLE RESERVATIONS
        ================================== */

        // Table Reservation List
        Route::get('/reservations', [
            AdminReservationController::class,
            'index',
        ])->name('reservations.index');


        // Confirm or Decline
        Route::patch(
            '/reservations/{reservation}/status',
            [
                AdminReservationController::class,
                'updateStatus',
            ]
        )->name('reservations.update-status');


        // Delete Declined Table Reservation
        Route::delete(
            '/reservations/{reservation}',
            [
                AdminReservationController::class,
                'destroy',
            ]
        )->name('reservations.destroy');


        /* ==================================
           LOGOUT
        ================================== */

        Route::post('/logout', [
            AdminAuthController::class,
            'logout',
        ])->name('logout');

    });

    require __DIR__ . '/menu_admin.php';