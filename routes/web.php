<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\DocumentRequestController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\StripeWebhookController;
use App\Http\Controllers\TutorController;
use App\Http\Controllers\WritingSupportController;
use App\Http\Middleware\EnsureAdmin;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/policies', [PageController::class, 'policies'])->name('policies');
Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
Route::get('/services/{service}', [ServiceController::class, 'show'])->name('services.show');
Route::get('/tutors', [TutorController::class, 'index'])->name('tutors.index');
Route::get('/writing-support', [WritingSupportController::class, 'index'])->name('writing.index');
Route::bind('docRequest', fn (string $value) => \App\Models\DocumentRequest::where('reference', $value)->firstOrFail());

Route::post('/stripe/webhook', StripeWebhookController::class)->name('stripe.webhook');

// Cron replacement for hosting without a scheduler: ping this URL hourly.
Route::get('/cron/{token}', function (string $token) {
    $expected = (string) config('everwell.cron_token');
    abort_unless($expected !== '' && hash_equals($expected, $token), 404);
    \Illuminate\Support\Facades\Artisan::call('everwell:expire-unpaid');

    return response('ok', 200)->header('Content-Type', 'text/plain');
})->middleware('throttle:10,1')->name('cron');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [DashboardController::class, 'profile'])->name('profile');
    Route::put('/profile', [DashboardController::class, 'updateProfile'])->name('profile.update');

    Route::get('/book', [BookingController::class, 'create'])->name('bookings.create');
    Route::post('/book', [BookingController::class, 'store'])->name('bookings.store')->middleware('throttle:20,1');
    Route::get('/bookings/{booking}', [BookingController::class, 'show'])->name('bookings.show');
    Route::post('/bookings/{booking}/pay', [BookingController::class, 'pay'])->name('bookings.pay');
    Route::get('/bookings/{booking}/success', [BookingController::class, 'success'])->name('bookings.success');
    Route::post('/bookings/{booking}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
    Route::post('/bookings/{booking}/review', [ReviewController::class, 'store'])->name('bookings.review');

    Route::get('/feedback/new', [DocumentRequestController::class, 'create'])->name('requests.create');
    Route::post('/feedback', [DocumentRequestController::class, 'store'])->name('requests.store')->middleware('throttle:10,1');
    Route::get('/feedback/{docRequest}', [DocumentRequestController::class, 'show'])->name('requests.show');
    Route::post('/feedback/{docRequest}/pay', [DocumentRequestController::class, 'pay'])->name('requests.pay');
    Route::get('/feedback/{docRequest}/success', [DocumentRequestController::class, 'success'])->name('requests.success');
    Route::post('/feedback/{docRequest}/cancel', [DocumentRequestController::class, 'cancel'])->name('requests.cancel');
    Route::get('/files/{document}', [DocumentController::class, 'download'])->name('documents.download');
});

Route::middleware(['auth', EnsureAdmin::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', Admin\DashboardController::class)->name('dashboard');
    Route::get('/bookings', [Admin\BookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/{booking}', [Admin\BookingController::class, 'show'])->name('bookings.show');
    Route::put('/bookings/{booking}', [Admin\BookingController::class, 'update'])->name('bookings.update');
    Route::get('/services', [Admin\ServiceController::class, 'index'])->name('services.index');
    Route::put('/services/{service}', [Admin\ServiceController::class, 'update'])->name('services.update');
    Route::get('/requests', [Admin\DocumentRequestController::class, 'index'])->name('requests.index');
    Route::get('/requests/{docRequest}', [Admin\DocumentRequestController::class, 'show'])->name('requests.show');
    Route::put('/requests/{docRequest}', [Admin\DocumentRequestController::class, 'update'])->name('requests.update');
    Route::post('/requests/{docRequest}/feedback', [Admin\DocumentRequestController::class, 'deliver'])->name('requests.deliver');
    Route::resource('tutors', Admin\TutorController::class)->except('show');
    Route::get('/reviews', [Admin\ReviewController::class, 'index'])->name('reviews.index');
    Route::put('/reviews/{review}', [Admin\ReviewController::class, 'update'])->name('reviews.update');
    Route::delete('/reviews/{review}', [Admin\ReviewController::class, 'destroy'])->name('reviews.destroy');
});
