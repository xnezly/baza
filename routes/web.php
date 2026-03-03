<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AvailabilityController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CabinetController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MainController::class, 'index']);
Route::get('/register', [AuthController::class, 'registerPage']);
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'loginPage'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/about', [MainController::class, 'about']);
Route::get('/rooms', [MainController::class, 'rooms'])->name('rooms');
Route::get('/contacts', [MainController::class, 'contacts']);
Route::get('/rooms/{room}', [MainController::class, 'roomShow'])->name('room.show');

Route::get('/booking', [AvailabilityController::class, 'index'])->name('booking.calendar');
Route::post('/booking/check', [AvailabilityController::class, 'checkAvailability'])->name('booking.check');
Route::get('/booking/room/{roomId}/check/{checkIn}/{checkOut}', [AvailabilityController::class, 'isRoomAvailable'])
    ->name('booking.room.check');

Route::get('/room/{room}/book', [BookingController::class, 'create'])->name('booking.create')->middleware('auth');
Route::post('/room/{room}/book', [BookingController::class, 'store'])->name('booking.store')->middleware('auth');

// Публичные маршруты
Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
Route::post('/service-order', [ServiceController::class, 'order'])
    ->name('services.order')
    ->middleware('auth');

// Админ-дашборд (точка входа после логина)
Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
})->middleware(['auth', 'admin'])->name('admin.dashboard');
// Админские маршруты
Route::prefix('admin')->middleware(['auth', 'admin'])->name('admin.')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
// Заявки на бронирование
    Route::get('/applications', [App\Http\Controllers\Admin\ApplicationController::class, 'index'])->name('applications.index');
    Route::get('/applications/{application}', [App\Http\Controllers\Admin\ApplicationController::class, 'show'])->name('applications.show');
    Route::post('/applications/{application}/status', [App\Http\Controllers\Admin\ApplicationController::class, 'updateStatus'])->name('applications.status');
    Route::delete('/applications/{application}', [App\Http\Controllers\Admin\ApplicationController::class, 'destroy'])->name('applications.destroy');

    // Номера - CRUD
    Route::get('/rooms', [App\Http\Controllers\Admin\RoomController::class, 'index'])->name('rooms.index');
    Route::get('/rooms/create', [App\Http\Controllers\Admin\RoomController::class, 'create'])->name('rooms.create');
    Route::post('/rooms', [App\Http\Controllers\Admin\RoomController::class, 'store'])->name('rooms.store');
    Route::get('/rooms/{room}', [App\Http\Controllers\Admin\RoomController::class, 'show'])->name('rooms.show');
    Route::get('/rooms/{room}/edit', [App\Http\Controllers\Admin\RoomController::class, 'edit'])->name('rooms.edit');
    Route::put('/rooms/{room}', [App\Http\Controllers\Admin\RoomController::class, 'update'])->name('rooms.update');
    Route::delete('/rooms/{room}', [App\Http\Controllers\Admin\RoomController::class, 'destroy'])->name('rooms.destroy');

    // Услуги - CRUD
    Route::get('/services', [ServiceController::class, 'adminIndex'])->name('services.index');
    Route::get('/services/create', [ServiceController::class, 'adminCreate'])->name('services.create');
    Route::post('/services', [ServiceController::class, 'adminStore'])->name('services.store');
    Route::get('/services/{service}/edit', [ServiceController::class, 'adminEdit'])->name('services.edit');
    Route::put('/services/{service}', [ServiceController::class, 'adminUpdate'])->name('services.update');
    Route::delete('/services/{service}', [ServiceController::class, 'adminDestroy'])->name('services.destroy');
    Route::post('/services/{service}/toggle', [ServiceController::class, 'adminToggleStatus'])->name('services.toggle');

});

// Личный кабинет
Route::get('/cabinet', [CabinetController::class, 'index'])->name('cabinet')->middleware('auth');
Route::post('/cabinet/application/{application}/cancel', [CabinetController::class, 'cancel'])->name('application.cancel')->middleware('auth');
