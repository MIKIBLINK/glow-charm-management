<?php

use Illuminate\Support\Facades\Route;

// Public Controllers
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\ServiceCatalogController;
use App\Http\Controllers\Public\ProductCatalogController;
use App\Http\Controllers\Public\BookingController;
use App\Http\Controllers\Public\CartController;
use App\Http\Controllers\Public\CheckoutController;

// Auth Controllers
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ProfileController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\NewPasswordController;

// Customer Controllers
use App\Http\Controllers\Customer\CustomerDashboardController;
use App\Http\Controllers\Customer\CustomerAppointmentController;
use App\Http\Controllers\Customer\CustomerOrderController;
use App\Http\Controllers\Customer\CustomerReviewController;
use App\Http\Controllers\Customer\CustomerNotificationController;

// Staff Controllers
use App\Http\Controllers\Staff\StaffDashboardController;
use App\Http\Controllers\Staff\StaffAppointmentController;
use App\Http\Controllers\Staff\StaffTreatmentController;
use App\Http\Controllers\Staff\StaffScheduleController;

// Admin Controllers
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminStaffController;
use App\Http\Controllers\Admin\AdminCategoryController;
use App\Http\Controllers\Admin\AdminServiceController;
use App\Http\Controllers\Admin\AdminProductController;
use App\Http\Controllers\Admin\AdminInventoryController;
use App\Http\Controllers\Admin\AdminAppointmentController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\AdminReportController;
use App\Http\Controllers\Admin\AdminSettingController;
use App\Http\Controllers\Admin\AdminAuditLogController;
use App\Http\Controllers\Admin\AdminReviewController;
use App\Http\Controllers\Pos\PosController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');

// Services
Route::get('/services', [ServiceCatalogController::class, 'index'])->name('services.index');
Route::get('/services/{slug}', [ServiceCatalogController::class, 'show'])->name('services.show');

// Products
Route::get('/products', [ProductCatalogController::class, 'index'])->name('products.index');
Route::get('/products/{slug}', [ProductCatalogController::class, 'show'])->name('products.show');

// Booking Engine
Route::get('/booking', [BookingController::class, 'create'])->name('booking.create');
Route::get('/api/booking/slots', [BookingController::class, 'getSlots'])->name('booking.slots');
Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
Route::get('/booking/confirmation/{reference}', [BookingController::class, 'confirmation'])->name('booking.confirmation');

// Cart & Shopping
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');

// Checkout
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'process'])->name('checkout.process');

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');
Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
Route::post('/reset-password', [NewPasswordController::class, 'store'])->name('password.store');

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// Authenticated Shared Profile
Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
});

Route::middleware(['auth', 'active', 'pos'])->prefix('pos')->name('pos.')->group(function () {
    Route::get('/', [PosController::class, 'index'])->name('index');
    Route::post('/customers', [PosController::class, 'storeCustomer'])->name('customers.store');
    Route::post('/checkout', [PosController::class, 'checkout'])->name('checkout');
    Route::get('/sales', [PosController::class, 'sales'])->name('sales');
    Route::get('/sales/{order}/receipt', [PosController::class, 'receipt'])->name('receipt');
});

/*
|--------------------------------------------------------------------------
| Customer Portal Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'active', 'role:customer'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/dashboard', [CustomerDashboardController::class, 'index'])->name('dashboard');

    // Appointments
    Route::get('/appointments', [CustomerAppointmentController::class, 'index'])->name('appointments.index');
    Route::get('/appointments/{id}', [CustomerAppointmentController::class, 'show'])->name('appointments.show');
    Route::post('/appointments/{id}/cancel', [CustomerAppointmentController::class, 'cancel'])->name('appointments.cancel');
    Route::post('/appointments/{id}/reschedule', [CustomerAppointmentController::class, 'reschedule'])->name('appointments.reschedule');

    // Orders
    Route::get('/orders', [CustomerOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{id}', [CustomerOrderController::class, 'show'])->name('orders.show');
    Route::get('/orders/{id}/receipt', [CustomerOrderController::class, 'receipt'])->name('orders.receipt');

    // Reviews
    Route::post('/reviews', [CustomerReviewController::class, 'store'])->name('reviews.store');

    // Notifications
    Route::get('/notifications', [CustomerNotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [CustomerNotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/mark-all-read', [CustomerNotificationController::class, 'markAllAsRead'])->name('notifications.markAllRead');
});

/*
|--------------------------------------------------------------------------
| Staff / Nurse Portal Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'active', 'role:staff'])->prefix('staff')->name('staff.')->group(function () {
    Route::get('/dashboard', [StaffDashboardController::class, 'index'])->name('dashboard');

    // Assigned Appointments
    Route::get('/appointments', [StaffAppointmentController::class, 'index'])->name('appointments.index');
    Route::get('/appointments/{id}', [StaffAppointmentController::class, 'show'])->name('appointments.show');
    Route::post('/appointments/{id}/status', [StaffAppointmentController::class, 'updateStatus'])->name('appointments.status');
    Route::post('/appointments/{id}/treatment', [StaffTreatmentController::class, 'store'])->name('appointments.treatment');

    // Staff Schedule & Leaves
    Route::get('/schedule', [StaffScheduleController::class, 'index'])->name('schedule.index');
    Route::post('/schedule/leave', [StaffScheduleController::class, 'storeLeave'])->name('schedule.leave');
});

/*
|--------------------------------------------------------------------------
| Administrator Portal Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'active', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/pos/report', [PosController::class, 'report'])->name('pos.report');
    Route::post('/pos/sales/{order}/refund', [PosController::class, 'refund'])->name('pos.refund');
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // User Management
    Route::resource('users', AdminUserController::class)->except(['show', 'destroy']);
    Route::post('/users/{id}/toggle-status', [AdminUserController::class, 'toggleStatus'])->name('users.toggleStatus');

    // Staff Management
    Route::resource('staff', AdminStaffController::class)->except(['show', 'destroy']);
    Route::get('/staff/{id}/schedule', [AdminStaffController::class, 'schedule'])->name('staff.schedule');
    Route::post('/staff/{id}/schedule', [AdminStaffController::class, 'updateSchedule'])->name('staff.updateSchedule');

    // Categories
    Route::resource('categories', AdminCategoryController::class)->only(['index', 'store', 'update', 'destroy']);

    // Services
    Route::resource('services', AdminServiceController::class)->except(['show', 'destroy']);
    Route::post('/services/{id}/toggle-status', [AdminServiceController::class, 'toggleStatus'])->name('services.toggleStatus');

    // Products
    Route::resource('products', AdminProductController::class)->except(['show', 'destroy']);
    Route::post('/products/{id}/toggle-status', [AdminProductController::class, 'toggleStatus'])->name('products.toggleStatus');

    // Inventory
    Route::get('/inventory', [AdminInventoryController::class, 'index'])->name('inventory.index');
    Route::post('/inventory/adjust', [AdminInventoryController::class, 'adjust'])->name('inventory.adjust');

    // Appointments Administration
    Route::get('/appointments', [AdminAppointmentController::class, 'index'])->name('appointments.index');
    Route::get('/appointments/{id}', [AdminAppointmentController::class, 'show'])->name('appointments.show');
    Route::post('/appointments/{id}/status', [AdminAppointmentController::class, 'updateStatus'])->name('appointments.status');
    Route::post('/appointments/{id}/reschedule', [AdminAppointmentController::class, 'reschedule'])->name('appointments.reschedule');

    // Orders & Payments
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{id}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{id}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');
    Route::post('/orders/{id}/verify-payment', [AdminOrderController::class, 'verifyPayment'])->name('orders.verifyPayment');
    Route::get('/orders/{id}/payment-proof', [AdminOrderController::class, 'paymentProof'])->name('orders.paymentProof');
    Route::get('/orders/{id}/receipt', [AdminOrderController::class, 'receipt'])->name('orders.receipt');

    // Reports & Analytics
    Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export/appointments', [AdminReportController::class, 'exportAppointments'])->name('reports.exportAppointments');
    Route::get('/reports/export/sales', [AdminReportController::class, 'exportSales'])->name('reports.exportSales');

    // Clinic Settings
    Route::get('/settings', [AdminSettingController::class, 'index'])->name('settings.index');
    Route::put('/settings', [AdminSettingController::class, 'update'])->name('settings.update');

    // Audit Logs
    Route::get('/audit-logs', [AdminAuditLogController::class, 'index'])->name('auditLogs.index');

    // Review moderation
    Route::get('/reviews', [AdminReviewController::class, 'index'])->name('reviews.index');
    Route::post('/reviews/{id}/moderate', [AdminReviewController::class, 'moderate'])->name('reviews.moderate');
});
