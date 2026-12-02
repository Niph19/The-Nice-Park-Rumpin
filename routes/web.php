<?php

use App\Http\Controllers\CatalogController;
use App\Http\Controllers\DailyQuotaController;
use App\Http\Controllers\ETicketController;
use App\Http\Controllers\GeneralTicketOrderController;
use App\Http\Controllers\HolidayController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ManagementContentController;
use App\Http\Controllers\ManagementDashboardController;
use App\Http\Controllers\ManagementETicketController;
use App\Http\Controllers\ManagementLoginController;
use App\Http\Controllers\ManagementOrderController;
use App\Http\Controllers\ManagementPaymentController;
use App\Http\Controllers\ManagementReportController;
use App\Http\Controllers\ManagementSchoolRequestController;
use App\Http\Controllers\MidtransNotificationController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicInformationController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\SchoolRequestController;
use App\Http\Controllers\StaffAccountController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\VisitCalendarController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicInformationController::class, 'home'])->name('home');
Route::get('/guide', [PublicInformationController::class, 'guide'])->name('guide');
Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/catalog/{product}', [CatalogController::class, 'show'])->name('catalog.show');
Route::get('/calendar', [VisitCalendarController::class, 'index'])->name('calendar.index');
Route::post('/midtrans/notifications', MidtransNotificationController::class)->name('midtrans.notifications');

Route::get('/register', [RegistrationController::class, 'create'])->name('register');
Route::post('/register', [RegistrationController::class, 'store'])->name('register.store');
Route::get('/login', [LoginController::class, 'create'])->name('login');
Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:login')->name('login.store');
Route::get('/forgot-password', [LoginController::class, 'requestPasswordReset'])->name('password.request');
Route::post('/forgot-password', [LoginController::class, 'sendPasswordResetLink'])->middleware('throttle:login')->name('password.email');
Route::get('/reset-password/{token}', [LoginController::class, 'resetPassword'])->name('password.reset');
Route::post('/reset-password', [LoginController::class, 'updatePassword'])->middleware('throttle:login')->name('password.update');

Route::prefix('management')->name('management.')->group(function () {
    Route::get('/login', [ManagementLoginController::class, 'create'])->name('login');
    Route::post('/login', [ManagementLoginController::class, 'store'])->middleware('throttle:login')->name('login.store');
    Route::get('/', ManagementDashboardController::class)->middleware(['auth', 'role:petugas,admin'])->name('dashboard');
    Route::resource('staff', StaffAccountController::class)->except(['show', 'destroy'])->middleware(['auth', 'role:admin']);
    Route::resource('tickets', TicketController::class)->except(['show'])->middleware(['auth', 'role:admin']);
    Route::get('/packages', [TicketController::class, 'packages'])->middleware(['auth', 'role:admin'])->name('packages.index');
    Route::get('/packages/create', [TicketController::class, 'createPackage'])->middleware(['auth', 'role:admin'])->name('packages.create');
    Route::post('/packages', [TicketController::class, 'storePackage'])->middleware(['auth', 'role:admin'])->name('packages.store');
    Route::get('/packages/{package}/edit', [TicketController::class, 'editPackage'])->middleware(['auth', 'role:admin'])->name('packages.edit');
    Route::put('/packages/{package}', [TicketController::class, 'updatePackage'])->middleware(['auth', 'role:admin'])->name('packages.update');
    Route::delete('/packages/{package}', [TicketController::class, 'destroyPackage'])->middleware(['auth', 'role:admin'])->name('packages.destroy');
    Route::get('/quotas', [DailyQuotaController::class, 'index'])->middleware(['auth', 'role:admin'])->name('quotas.index');
    Route::post('/quotas', [DailyQuotaController::class, 'store'])->middleware(['auth', 'role:admin'])->name('quotas.store');
    Route::put('/quotas/{quota}', [DailyQuotaController::class, 'update'])->middleware(['auth', 'role:admin'])->name('quotas.update');
    Route::get('/holidays', [HolidayController::class, 'index'])->middleware(['auth', 'role:admin'])->name('holidays.index');
    Route::post('/holidays', [HolidayController::class, 'store'])->middleware(['auth', 'role:admin'])->name('holidays.store');
    Route::put('/holidays/{holiday}', [HolidayController::class, 'update'])->middleware(['auth', 'role:admin'])->name('holidays.update');
    Route::delete('/holidays/{holiday}', [HolidayController::class, 'destroy'])->middleware(['auth', 'role:admin'])->name('holidays.destroy');
    Route::get('/school-requests', [ManagementSchoolRequestController::class, 'index'])->middleware(['auth', 'role:petugas,admin'])->name('school-requests.index');
    Route::get('/school-requests/{schoolRequest}', [ManagementSchoolRequestController::class, 'show'])->middleware(['auth', 'role:petugas,admin'])->name('school-requests.show');
    Route::post('/school-requests/{schoolRequest}/review', [ManagementSchoolRequestController::class, 'review'])->middleware(['auth', 'role:petugas,admin'])->name('school-requests.review');
    Route::get('/orders', [ManagementOrderController::class, 'index'])->middleware(['auth', 'role:petugas,admin'])->name('orders.index');
    Route::get('/orders/{order}', [ManagementOrderController::class, 'show'])->middleware(['auth', 'role:petugas,admin'])->name('orders.show');
    Route::get('/payments', [ManagementPaymentController::class, 'index'])->middleware(['auth', 'role:petugas,admin'])->name('payments.index');
    Route::post('/payments/{payment}/verify', [ManagementPaymentController::class, 'verify'])->middleware(['auth', 'role:petugas,admin'])->name('payments.verify');
    Route::get('/tickets/validate', [ManagementETicketController::class, 'create'])->middleware(['auth', 'role:petugas,admin'])->name('tickets.validation');
    Route::post('/tickets/validate', [ManagementETicketController::class, 'store'])->middleware(['auth', 'role:petugas,admin'])->name('tickets.validate');
    Route::get('/reports', [ManagementReportController::class, 'index'])->middleware(['auth', 'role:admin'])->name('reports.index');
    Route::get('/reports/pdf', [ManagementReportController::class, 'download'])->middleware(['auth', 'role:admin'])->name('reports.pdf');
    Route::get('/content', [ManagementContentController::class, 'index'])->middleware(['auth', 'role:admin'])->name('content.index');
    Route::put('/content/settings', [ManagementContentController::class, 'updateSettings'])->middleware(['auth', 'role:admin'])->name('content.settings.update');
    Route::post('/content/faqs', [ManagementContentController::class, 'storeFaq'])->middleware(['auth', 'role:admin'])->name('content.faqs.store');
    Route::put('/content/faqs/{faq}', [ManagementContentController::class, 'updateFaq'])->middleware(['auth', 'role:admin'])->name('content.faqs.update');
    Route::delete('/content/faqs/{faq}', [ManagementContentController::class, 'destroyFaq'])->middleware(['auth', 'role:admin'])->name('content.faqs.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
});

Route::middleware(['auth', 'role:pengunjung'])->group(function () {
    Route::get('/orders', [GeneralTicketOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/create', [GeneralTicketOrderController::class, 'create'])->name('orders.create');
    Route::post('/orders', [GeneralTicketOrderController::class, 'store'])->name('orders.store');
    Route::get('/orders/{order}', [GeneralTicketOrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/cancel', [GeneralTicketOrderController::class, 'cancel'])->name('orders.cancel');
    Route::get('/school-requests', [SchoolRequestController::class, 'index'])->name('school-requests.index');
    Route::get('/school-requests/create', [SchoolRequestController::class, 'create'])->name('school-requests.create');
    Route::post('/school-requests', [SchoolRequestController::class, 'store'])->name('school-requests.store');
    Route::get('/school-requests/{schoolRequest}/edit', [SchoolRequestController::class, 'edit'])->name('school-requests.edit');
    Route::put('/school-requests/{schoolRequest}', [SchoolRequestController::class, 'update'])->name('school-requests.update');
    Route::post('/school-requests/{schoolRequest}/cancel', [SchoolRequestController::class, 'cancel'])->name('school-requests.cancel');
    Route::get('/tickets/{ticket}/download', [ETicketController::class, 'download'])->name('tickets.download');
    Route::post('/orders/{order}/payments', [PaymentController::class, 'store'])->name('orders.payments.store');
    Route::get('/orders/{order}/payments/finish', [PaymentController::class, 'finish'])->name('orders.payments.finish');
    Route::post('/orders/{order}/payments/status', [PaymentController::class, 'refreshStatus'])->name('orders.payments.status');
    Route::get('/payments/{payment}', [PaymentController::class, 'show'])->name('payments.show');
});
