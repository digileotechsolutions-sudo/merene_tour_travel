<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ContentController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ConsultationController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\SitePageController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/about', [SitePageController::class, 'about'])->name('about');
Route::get('/services', [SitePageController::class, 'services'])->name('services');
Route::get('/services/{service}', [SitePageController::class, 'service'])
    ->whereIn('service', ['flight-booking', 'hotel-reservations', 'travel-consultation'])
    ->name('services.show');
Route::get('/destinations', [SitePageController::class, 'destinations'])->name('destinations');
Route::get('/destinations/{destination}', [SitePageController::class, 'destination'])
    ->whereIn('destination', ['dubai', 'united-kingdom', 'canada', 'united-states', 'france', 'australia', 'rome', 'turkey', 'saudi-arabia'])
    ->name('destinations.show');
Route::get('/gallery', [SitePageController::class, 'gallery'])->name('gallery');
Route::get('/visa-assistance', [SitePageController::class, 'visaAssistance'])->name('visa-assistance');
Route::get('/contact', [SitePageController::class, 'contact'])->name('contact');
Route::get('/blog', BlogController::class)->name('blog.index');
Route::get('/health', fn () => response('OK', 200))->name('health');
Route::get('/consultation-received.html', fn () => response()->view('consultation-received'))->name('consultation.received');
Route::post('/consultations', [ConsultationController::class, 'store'])->name('consultations.store');
Route::get('/media/{id}', [MediaController::class, 'show'])->whereNumber('id')->name('media.show');

Route::get('/login', [LoginController::class, 'create'])->name('login');
Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:5,1')->name('login.store');

Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/', [AdminController::class, 'index'])->name('dashboard');
    Route::post('/content', [ContentController::class, 'store'])->name('content.store');
});
