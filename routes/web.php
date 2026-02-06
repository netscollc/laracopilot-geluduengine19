<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\DriverController;
use App\Http\Controllers\Admin\VehicleController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\AffiliateController;
use App\Http\Controllers\Admin\InvoiceController;
use App\Http\Controllers\Admin\ContractController;
use App\Http\Controllers\Client\ClientPortalController;
use App\Http\Controllers\Client\ClientBookingController;
use App\Http\Controllers\Driver\DriverPortalController;
use App\Http\Controllers\Driver\DriverScheduleController;
use App\Http\Controllers\Affiliate\AffiliatePortalController;

Route::get('/', function () { return view('welcome'); });

// Admin Authentication
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login']);
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

// Admin Dashboard
Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

// Admin Bookings
Route::get('/admin/bookings', [BookingController::class, 'index'])->name('admin.bookings.index');
Route::get('/admin/bookings/create', [BookingController::class, 'create'])->name('admin.bookings.create');
Route::post('/admin/bookings', [BookingController::class, 'store'])->name('admin.bookings.store');
Route::get('/admin/bookings/{id}', [BookingController::class, 'show'])->name('admin.bookings.show');
Route::get('/admin/bookings/{id}/edit', [BookingController::class, 'edit'])->name('admin.bookings.edit');
Route::put('/admin/bookings/{id}', [BookingController::class, 'update'])->name('admin.bookings.update');
Route::delete('/admin/bookings/{id}', [BookingController::class, 'destroy'])->name('admin.bookings.destroy');
Route::post('/admin/bookings/{id}/assign-driver', [BookingController::class, 'assignDriver'])->name('admin.bookings.assign-driver');

// Admin Drivers
Route::get('/admin/drivers', [DriverController::class, 'index'])->name('admin.drivers.index');
Route::get('/admin/drivers/create', [DriverController::class, 'create'])->name('admin.drivers.create');
Route::post('/admin/drivers', [DriverController::class, 'store'])->name('admin.drivers.store');
Route::get('/admin/drivers/{id}', [DriverController::class, 'show'])->name('admin.drivers.show');
Route::get('/admin/drivers/{id}/edit', [DriverController::class, 'edit'])->name('admin.drivers.edit');
Route::put('/admin/drivers/{id}', [DriverController::class, 'update'])->name('admin.drivers.update');
Route::delete('/admin/drivers/{id}', [DriverController::class, 'destroy'])->name('admin.drivers.destroy');

// Admin Vehicles
Route::get('/admin/vehicles', [VehicleController::class, 'index'])->name('admin.vehicles.index');
Route::get('/admin/vehicles/create', [VehicleController::class, 'create'])->name('admin.vehicles.create');
Route::post('/admin/vehicles', [VehicleController::class, 'store'])->name('admin.vehicles.store');
Route::get('/admin/vehicles/{id}/edit', [VehicleController::class, 'edit'])->name('admin.vehicles.edit');
Route::put('/admin/vehicles/{id}', [VehicleController::class, 'update'])->name('admin.vehicles.update');
Route::delete('/admin/vehicles/{id}', [VehicleController::class, 'destroy'])->name('admin.vehicles.destroy');

// Admin Clients
Route::get('/admin/clients', [ClientController::class, 'index'])->name('admin.clients.index');
Route::get('/admin/clients/create', [ClientController::class, 'create'])->name('admin.clients.create');
Route::post('/admin/clients', [ClientController::class, 'store'])->name('admin.clients.store');
Route::get('/admin/clients/{id}', [ClientController::class, 'show'])->name('admin.clients.show');
Route::get('/admin/clients/{id}/edit', [ClientController::class, 'edit'])->name('admin.clients.edit');
Route::put('/admin/clients/{id}', [ClientController::class, 'update'])->name('admin.clients.update');
Route::delete('/admin/clients/{id}', [ClientController::class, 'destroy'])->name('admin.clients.destroy');

// Admin Affiliates
Route::get('/admin/affiliates', [AffiliateController::class, 'index'])->name('admin.affiliates.index');
Route::get('/admin/affiliates/create', [AffiliateController::class, 'create'])->name('admin.affiliates.create');
Route::post('/admin/affiliates', [AffiliateController::class, 'store'])->name('admin.affiliates.store');
Route::get('/admin/affiliates/{id}/edit', [AffiliateController::class, 'edit'])->name('admin.affiliates.edit');
Route::put('/admin/affiliates/{id}', [AffiliateController::class, 'update'])->name('admin.affiliates.update');
Route::delete('/admin/affiliates/{id}', [AffiliateController::class, 'destroy'])->name('admin.affiliates.destroy');

// Admin Invoices
Route::get('/admin/invoices', [InvoiceController::class, 'index'])->name('admin.invoices.index');
Route::get('/admin/invoices/create', [InvoiceController::class, 'create'])->name('admin.invoices.create');
Route::post('/admin/invoices', [InvoiceController::class, 'store'])->name('admin.invoices.store');
Route::get('/admin/invoices/{id}', [InvoiceController::class, 'show'])->name('admin.invoices.show');
Route::get('/admin/invoices/{id}/send', [InvoiceController::class, 'send'])->name('admin.invoices.send');

// Admin Contracts
Route::get('/admin/contracts', [ContractController::class, 'index'])->name('admin.contracts.index');
Route::get('/admin/contracts/create', [ContractController::class, 'create'])->name('admin.contracts.create');
Route::post('/admin/contracts', [ContractController::class, 'store'])->name('admin.contracts.store');
Route::get('/admin/contracts/{id}', [ContractController::class, 'show'])->name('admin.contracts.show');
Route::get('/admin/contracts/{id}/edit', [ContractController::class, 'edit'])->name('admin.contracts.edit');
Route::put('/admin/contracts/{id}', [ContractController::class, 'update'])->name('admin.contracts.update');

// Client Portal
Route::get('/client/login', [ClientPortalController::class, 'showLogin'])->name('client.login');
Route::post('/client/login', [ClientPortalController::class, 'login']);
Route::post('/client/logout', [ClientPortalController::class, 'logout'])->name('client.logout');
Route::get('/client/dashboard', [ClientPortalController::class, 'dashboard'])->name('client.dashboard');
Route::get('/client/bookings', [ClientBookingController::class, 'index'])->name('client.bookings.index');
Route::get('/client/bookings/create', [ClientBookingController::class, 'create'])->name('client.bookings.create');
Route::post('/client/bookings', [ClientBookingController::class, 'store'])->name('client.bookings.store');
Route::get('/client/bookings/{id}', [ClientBookingController::class, 'show'])->name('client.bookings.show');

// Driver Portal
Route::get('/driver/login', [DriverPortalController::class, 'showLogin'])->name('driver.login');
Route::post('/driver/login', [DriverPortalController::class, 'login']);
Route::post('/driver/logout', [DriverPortalController::class, 'logout'])->name('driver.logout');
Route::get('/driver/dashboard', [DriverPortalController::class, 'dashboard'])->name('driver.dashboard');
Route::get('/driver/schedule', [DriverScheduleController::class, 'index'])->name('driver.schedule.index');
Route::post('/driver/schedule/{id}/complete', [DriverScheduleController::class, 'complete'])->name('driver.schedule.complete');

// Affiliate Portal
Route::get('/affiliate/login', [AffiliatePortalController::class, 'showLogin'])->name('affiliate.login');
Route::post('/affiliate/login', [AffiliatePortalController::class, 'login']);
Route::post('/affiliate/logout', [AffiliatePortalController::class, 'logout'])->name('affiliate.logout');
Route::get('/affiliate/dashboard', [AffiliatePortalController::class, 'dashboard'])->name('affiliate.dashboard');
Route::post('/affiliate/bookings', [AffiliatePortalController::class, 'createBooking'])->name('affiliate.bookings.store');