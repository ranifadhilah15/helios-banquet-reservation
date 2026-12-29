<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\CalendarBlockController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DiningPackageAdminController;
use App\Http\Controllers\Admin\EventPackageAdminController;
use App\Http\Controllers\Admin\GalleryAdminController;
use App\Http\Controllers\Admin\MenuItemAdminController;
use App\Http\Controllers\Admin\NotificationAdminController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\ReservationManagementController;
use App\Http\Controllers\Admin\TableReservationAdminController;
use App\Http\Controllers\DiningReservationController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PaymentGatewayController;
use App\Http\Controllers\ReservationController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Frontend Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery.index');
Route::get('/reservations', [ReservationController::class, 'index'])->name('reservations.index');
Route::get('/api/calendar-availability', [ReservationController::class, 'checkAvailability'])->name('reservations.availability');
Route::post('/reservations', [ReservationController::class, 'store'])->name('reservations.store');

// Dining & Table Reservations Routes (Model B)
Route::get('/dining', [DiningReservationController::class, 'index'])->name('dining.index');
Route::post('/dining/reservations', [DiningReservationController::class, 'store'])->name('dining.store');

// Payment Gateway Routes (PRD F-11)
Route::get('/payments/checkout/{id}', [PaymentGatewayController::class, 'simulate'])->name('payment.simulate');
Route::post('/payments/checkout/{id}/confirm', [PaymentGatewayController::class, 'confirmSimulation'])->name('payment.confirm-simulation');
Route::post('/api/payments/checkout/{id}', [PaymentGatewayController::class, 'checkout'])->name('payment.checkout');
Route::post('/api/payments/webhook', [PaymentGatewayController::class, 'webhook'])->name('payment.webhook');

/*
|--------------------------------------------------------------------------
| Admin Authentication Routes
|--------------------------------------------------------------------------
*/
Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

/*
|--------------------------------------------------------------------------
| Admin Protected Back-Office Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function () {
        return redirect()->route('admin.dashboard');
    });

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Reservations Management
    Route::get('/reservations', [ReservationManagementController::class, 'index'])->name('reservations.index');
    Route::get('/reservations/{id}', [ReservationManagementController::class, 'show'])->name('reservations.show');
    Route::put('/reservations/{id}/status', [ReservationManagementController::class, 'updateStatus'])->name('reservations.update-status');

    // Calendar Blocker
    Route::get('/calendar', [CalendarBlockController::class, 'index'])->name('calendar.index');
    Route::post('/calendar/block', [CalendarBlockController::class, 'store'])->name('calendar.block');
    Route::delete('/calendar/{id}', [CalendarBlockController::class, 'destroy'])->name('calendar.unblock');

    // Gallery CRUD
    Route::resource('gallery', GalleryAdminController::class)->names('gallery');

    // Menu Dining CRUD
    Route::resource('menu', MenuItemAdminController::class)->names('menu');

    // Payments Management
    Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
    Route::post('/payments', [PaymentController::class, 'store'])->name('payments.store');
    Route::post('/payments/{id}/proof', [PaymentController::class, 'uploadProof'])->name('payments.upload-proof');
    Route::put('/payments/{id}/status', [PaymentController::class, 'updateStatus'])->name('payments.update-status');

    // Table Reservations Management (Model B)
    Route::get('/table-reservations', [TableReservationAdminController::class, 'index'])->name('table-reservations.index');
    Route::get('/table-reservations/{id}', [TableReservationAdminController::class, 'show'])->name('table-reservations.show');
    Route::match(['put', 'patch'], '/table-reservations/{id}/status', [TableReservationAdminController::class, 'updateStatus'])->name('table-reservations.update-status');
    Route::match(['put', 'patch'], '/table-reservations/{id}/assign-table', [TableReservationAdminController::class, 'assignTable'])->name('table-reservations.assign-table');
    Route::delete('/table-reservations/{id}', [TableReservationAdminController::class, 'destroy'])->name('table-reservations.destroy');

    // Dining Packages CRUD
    Route::resource('dining-packages', DiningPackageAdminController::class)->names('dining-packages');

    // Hall & Banquet Event Packages CRUD
    Route::resource('event-packages', EventPackageAdminController::class)->names('event-packages');

    // Live Operational Notifications Poll & Status
    Route::get('/notifications/poll', [NotificationAdminController::class, 'poll'])->name('notifications.poll');
    Route::post('/notifications/mark-read', [NotificationAdminController::class, 'markRead'])->name('notifications.mark-read');
    Route::post('/notifications/mark-all-read', [NotificationAdminController::class, 'markAllRead'])->name('notifications.mark-all-read');
});
