<?php

use App\Http\Controllers\Public\AboutController;
use App\Http\Controllers\Public\BlogController;
use App\Http\Controllers\Public\BookingController;
use App\Http\Controllers\Public\CaseTrackerController;
use App\Http\Controllers\Public\ContactController;
use App\Http\Controllers\Public\CountryController;
use App\Http\Controllers\Public\EligibilityController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\LegalController;
use App\Http\Controllers\Public\LocaleController;
use App\Http\Controllers\Public\ProgramController;
use App\Http\Controllers\Public\ServiceController;
use App\Http\Controllers\Public\SitemapController;
use App\Http\Controllers\Public\StoryController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');

Route::get('/countries/{country:slug}', CountryController::class)->name('countries.show');
Route::get('/programs/{program:slug}', ProgramController::class)->name('programs.show');

Route::get('/eligibility/{program:slug}', [EligibilityController::class, 'create'])->name('eligibility.create');
Route::post('/eligibility/{program:slug}', [EligibilityController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('eligibility.store');
Route::get('/eligibility/{program:slug}/result/{lead}', [EligibilityController::class, 'result'])
    ->middleware('signed')
    ->name('eligibility.result');

Route::get('/about', AboutController::class)->name('about');
Route::get('/services', [ServiceController::class, 'index'])->name('services');
Route::get('/services/{slug}', [ServiceController::class, 'show'])->name('services.show');
Route::get('/success-stories', StoryController::class)->name('stories.index');

Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');

Route::get('/contact', [ContactController::class, 'create'])->name('contact.create');
Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('contact.store');

Route::get('/book', [BookingController::class, 'create'])->name('booking.create');
Route::get('/book/slots', [BookingController::class, 'slots'])
    ->middleware('throttle:60,1')
    ->name('booking.slots');
Route::post('/book', [BookingController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('booking.store');

Route::get('/case-tracker', [CaseTrackerController::class, 'index'])->name('tracker.index');
Route::post('/case-tracker/otp', [CaseTrackerController::class, 'sendOtp'])
    ->middleware('throttle:5,1')
    ->name('tracker.otp');
Route::post('/case-tracker/verify', [CaseTrackerController::class, 'verify'])
    ->middleware('throttle:10,1')
    ->name('tracker.verify');
Route::get('/case-tracker/case', [CaseTrackerController::class, 'show'])->name('tracker.show');
Route::post('/case-tracker/logout', [CaseTrackerController::class, 'logout'])->name('tracker.logout');

Route::get('/legal/privacy', [LegalController::class, 'privacy'])->name('legal.privacy');
Route::get('/legal/terms', [LegalController::class, 'terms'])->name('legal.terms');
Route::get('/legal/disclaimer', [LegalController::class, 'disclaimer'])->name('legal.disclaimer');

Route::get('/lang/{locale}', LocaleController::class)->whereIn('locale', ['en', 'ur'])->name('lang.switch');

// Unknown addresses go through the web middleware too, so the 404 page keeps the visitor's language.
Route::fallback(fn () => abort(404));
