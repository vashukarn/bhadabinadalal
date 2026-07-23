<?php

use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\ContactRevealController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LocalityController;
use App\Http\Controllers\Owner\BidController as OwnerBidController;
use App\Http\Controllers\Owner\PropertyController as OwnerPropertyController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');

Route::get('/og/property/{slug}.jpg', [\App\Http\Controllers\OgCardController::class, 'property'])->name('og.property');
Route::get('/og/locality/{slug}.jpg', [\App\Http\Controllers\OgCardController::class, 'locality'])->name('og.locality');

Route::view('/about', 'pages.about')->name('pages.about');
Route::view('/how-it-works', 'pages.how-it-works')->name('pages.how-it-works');
Route::view('/safety-tips', 'pages.safety-tips')->name('pages.safety-tips');
Route::view('/contact', 'pages.contact')->name('pages.contact');
Route::view('/terms', 'pages.terms')->name('pages.terms');
Route::view('/privacy', 'pages.privacy')->name('pages.privacy');

Route::get('/rentals', fn () => view('properties.index'))->name('properties.index');
Route::get('/rentals-in/{slug}', LocalityController::class)->name('localities.show');
Route::get('/rentals/{property:slug}', [PropertyController::class, 'show'])->name('properties.show');

Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth.login')->name('login');
    Route::view('/register', 'auth.register')->name('register');
});

Route::middleware(['auth', \App\Http\Middleware\AdminOnly::class])->prefix('admin')->name('admin.')->group(function () {
    Route::view('/intake', 'admin.intake')->name('intake');
    Route::view('/intake/bulk', 'admin.intake-bulk')->name('intake.bulk');
});

Route::middleware(\App\Http\Middleware\IntakeTokenAuth::class)
    ->post('/api/admin/intake/capture', [\App\Http\Controllers\Api\IntakeCaptureController::class, 'store'])
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class])
    ->name('api.intake.capture');

Route::middleware('auth')->group(function () {
    Route::post('/logout', LogoutController::class)->name('logout');
    Route::view('/verify-phone', 'auth.verify-phone')->name('phone.verify');

    Route::post('/api/firebase/verify-phone', [\App\Http\Controllers\Api\FirebaseAuthController::class, 'verifyPhone'])
        ->name('api.firebase.verify-phone');

    Route::post('/saved/{property:slug}', [FavoriteController::class, 'toggle'])->name('favorites.toggle');

    Route::post('/rentals/{property:slug}/reveal', ContactRevealController::class)
        ->middleware('throttle:10,1')
        ->name('properties.reveal');

    Route::prefix('dashboard')->name('dashboard.')->group(function () {
        Route::get('/', [DashboardController::class, 'overview'])->name('overview');
        Route::get('/listings', [DashboardController::class, 'listings'])->name('listings');
        Route::get('/bids-received', [DashboardController::class, 'bidsReceived'])->name('bids.received');
        Route::get('/bids-sent', [DashboardController::class, 'bidsSent'])->name('bids.sent');
        Route::get('/saved', [DashboardController::class, 'saved'])->name('saved');
        Route::get('/conversations', [DashboardController::class, 'conversations'])->name('conversations');
        Route::get('/profile', [DashboardController::class, 'profile'])->name('profile');
        Route::patch('/profile', [DashboardController::class, 'updateProfile'])->name('profile.update');
        Route::patch('/password', [DashboardController::class, 'updatePassword'])->name('password.update');
    });

    // Back-compat alias for the old /saved URL.
    Route::redirect('/saved', '/dashboard/saved', 301)->name('favorites.index');

    Route::prefix('owner')->name('owner.')->group(function () {
        Route::redirect('/properties', '/dashboard/listings', 301)->name('properties.index');
        Route::get('/properties/create', [OwnerPropertyController::class, 'create'])->name('properties.create');
        Route::get('/properties/{property:slug}/edit', [OwnerPropertyController::class, 'edit'])->name('properties.edit');
        Route::delete('/properties/{property:slug}', [OwnerPropertyController::class, 'destroy'])->name('properties.destroy');
        Route::post('/properties/{property:slug}/publish', [OwnerPropertyController::class, 'togglePublish'])->name('properties.publish');
        Route::post('/properties/{property:slug}/renew', [OwnerPropertyController::class, 'renew'])->name('properties.renew');

        Route::post('/bids/{bid}/accept', [OwnerBidController::class, 'accept'])->name('bids.accept');
        Route::post('/bids/{bid}/reject', [OwnerBidController::class, 'reject'])->name('bids.reject');
        Route::post('/bids/{bid}/counter', [OwnerBidController::class, 'counter'])->name('bids.counter');
    });
});
