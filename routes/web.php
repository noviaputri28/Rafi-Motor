<?php

use App\Enums\UserRole;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FileController;
use App\Livewire\Admin;
use App\Livewire\Finance;
use App\Livewire\Fleet;
use App\Livewire\Maintenance;
use App\Livewire\Portal;
use App\Livewire\Rental;
use App\Livewire\Reports;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::get('/media/{path}', function (string $path) {
    abort_if(str_contains($path, '..'), 404);
    abort_unless(Storage::disk('public')->exists($path), 404);

    return Storage::disk('public')->response($path);
})->where('path', '.*');

Route::get('/build/{path}', function (string $path) {
    $root = realpath(public_path('build'));
    $file = realpath(public_path('build/'.$path));

    abort_unless($root && $file && str_starts_with($file, $root.DIRECTORY_SEPARATOR), 404);

    $mime = match (strtolower(pathinfo($file, PATHINFO_EXTENSION))) {
        'css' => 'text/css; charset=utf-8',
        'js', 'mjs' => 'application/javascript; charset=utf-8',
        'json', 'map' => 'application/json; charset=utf-8',
        'svg' => 'image/svg+xml',
        'png' => 'image/png',
        'jpg', 'jpeg' => 'image/jpeg',
        'gif' => 'image/gif',
        'webp' => 'image/webp',
        'woff' => 'font/woff',
        'woff2' => 'font/woff2',
        default => 'application/octet-stream',
    };

    return response()->file($file, ['Content-Type' => $mime]);
})->where('path', '.*');

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1')->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        $role = UserRole::tryFrom(auth()->user()->role?->code ?? '');

        return $role ? redirect($role->dashboardRoute()) : redirect()->route('login');
    })->name('dashboard');

    Route::get('/reservations/{reservation}', Rental\ReservationShow::class)->name('reservations.show');
    Route::get('/invoices/{invoice}', Finance\InvoiceShow::class)->name('invoices.show');
    Route::get('/files/ktp/{customer}', [FileController::class, 'ktp'])->name('files.ktp');
    Route::get('/files/signature/{checkOut}', [FileController::class, 'signature'])->name('files.signature');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', Admin\Dashboard::class)->name('dashboard');
    Route::get('/users', Admin\UserIndex::class)->name('users');
    Route::get('/customers', Admin\CustomerIndex::class)->name('customers');
    Route::get('/categories', Admin\CategoryIndex::class)->name('categories');
    Route::get('/vehicles', Admin\VehicleIndex::class)->name('vehicles');
    Route::get('/payment-methods', Admin\PaymentMethodIndex::class)->name('payment-methods');
    Route::get('/pricing', Admin\PricingIndex::class)->name('pricing');
    Route::get('/activity-log', Admin\ActivityLogIndex::class)->name('activity-log');
});

Route::middleware(['auth', 'role:admin,rental'])->prefix('rental')->name('rental.')->group(function () {
    Route::get('/', Rental\Dashboard::class)->name('dashboard');
    Route::get('/search', Rental\SearchVehicles::class)->name('search');
    Route::get('/reservations', Rental\ReservationIndex::class)->name('reservations.index');
    Route::get('/reservations/create', Rental\ReservationForm::class)->name('reservations.create');
    Route::get('/reservations/{reservation}/edit', Rental\ReservationForm::class)->name('reservations.edit');
    Route::get('/customers', Admin\CustomerIndex::class)->name('customers');
});

Route::middleware(['auth', 'role:admin,fleet'])->prefix('fleet')->name('fleet.')->group(function () {
    Route::get('/', Fleet\Dashboard::class)->name('dashboard');
    Route::get('/checkouts', Fleet\CheckOutIndex::class)->name('checkouts.index');
    Route::get('/reservations/{reservation}/checkout', Fleet\CheckOutForm::class)->name('checkouts.create');
    Route::get('/checkins', Fleet\CheckInIndex::class)->name('checkins.index');
    Route::get('/checkouts/{checkOut}/checkin', Fleet\CheckInForm::class)->name('checkins.create');
});

Route::middleware(['auth', 'role:admin,maintenance'])->prefix('maintenance')->name('maintenance.')->group(function () {
    Route::get('/', Maintenance\Dashboard::class)->name('dashboard');
    Route::get('/records', Maintenance\MaintenanceIndex::class)->name('index');
});

Route::middleware(['auth', 'role:admin,finance'])->prefix('finance')->name('finance.')->group(function () {
    Route::get('/', Finance\Dashboard::class)->name('dashboard');
    Route::get('/invoices', Finance\InvoiceIndex::class)->name('invoices.index');
    Route::get('/payments', Finance\PaymentIndex::class)->name('payments.index');
    Route::get('/deposits', Finance\DepositIndex::class)->name('deposits.index');
    Route::get('/revenue', Finance\RevenueReport::class)->name('revenue');
});

Route::middleware(['auth', 'role:customer'])->prefix('portal')->name('portal.')->group(function () {
    Route::get('/', Portal\Dashboard::class)->name('dashboard');
    Route::get('/search', Rental\SearchVehicles::class)->name('search');
    Route::get('/book', Rental\ReservationForm::class)->name('book');
    Route::get('/reservations', Rental\ReservationIndex::class)->name('reservations');
});

Route::middleware(['auth', 'role:admin,rental,fleet,maintenance,finance'])->prefix('reports')->name('reports.')->group(function () {
    Route::get('/availability', Reports\Availability::class)->name('availability');
    Route::get('/maintenance', Reports\Maintenance::class)->name('maintenance');
    Route::get('/revenue', Reports\Revenue::class)->name('revenue');
});

Route::middleware(['auth', 'role:admin,rental,fleet,maintenance,finance'])->group(function () {
    Route::get('/tracking', Reports\Tracking::class)->name('reports.tracking');
});
