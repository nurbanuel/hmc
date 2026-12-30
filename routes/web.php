<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Member;
use App\Http\Controllers\Site;
use Illuminate\Support\Facades\Route;

// Public site
Route::get('/', Site\HomeController::class)->name('home');
Route::get('/kurumsal', [Site\PageController::class, 'corporate'])->name('corporate');
Route::get('/sayfa/{slug}', [Site\PageController::class, 'show'])->name('pages.show');
Route::get('/hizmetler', [Site\ServiceController::class, 'index'])->name('services.index');
Route::get('/hizmetler/{slug}', [Site\ServiceController::class, 'show'])->name('services.show');
Route::get('/nasil-calisiyoruz', Site\ProcessController::class)->name('process');
Route::get('/notlar', [Site\PostController::class, 'index'])->name('posts.index');
Route::get('/notlar/{slug}', [Site\PostController::class, 'show'])->name('posts.show');
Route::get('/mevzuat-takip-sistemi', [Site\RegulationController::class, 'index'])->name('regulations.index');
Route::get('/mevzuat-takip-sistemi/{slug}', [Site\RegulationController::class, 'show'])->name('regulations.show');

// Public forms
Route::middleware('throttle:10,1')->group(function () {
    Route::post('/talep-olustur', [Site\ServiceRequestController::class, 'store'])->name('service-requests.store');
    Route::post('/abonelik-talebi', [Site\SubscriptionRequestController::class, 'store'])->name('subscription-requests.store');
    Route::post('/iletisim', [Site\ContactController::class, 'store'])->name('contact.store');
});
Route::get('/talep-olustur', [Site\ServiceRequestController::class, 'create'])->name('service-requests.create');
Route::get('/abonelik-talebi', [Site\SubscriptionRequestController::class, 'create'])->name('subscription-requests.create');
Route::get('/iletisim', [Site\ContactController::class, 'create'])->name('contact.create');

// Members ("Danışmanlık İzleme")
Route::middleware('guest:member')->group(function () {
    Route::get('/uye-girisi', [Member\AuthController::class, 'showLogin'])->name('member.login');
    Route::post('/uye-girisi', [Member\AuthController::class, 'login'])->middleware('throttle:6,1');
    Route::get('/uye-ol', [Member\AuthController::class, 'showRegister'])->name('member.register');
    Route::post('/uye-ol', [Member\AuthController::class, 'register'])->middleware('throttle:6,1');
});
Route::middleware(['auth:member', 'member.active'])->group(function () {
    Route::get('/uye/panel', Member\DashboardController::class)->name('member.dashboard');
    Route::get('/uye/profil', [Member\ProfileController::class, 'edit'])->name('member.profile');
    Route::put('/uye/profil', [Member\ProfileController::class, 'update'])->name('member.profile.update');
    Route::put('/uye/sifre', [Member\ProfileController::class, 'updatePassword'])->name('member.password.update');
    Route::post('/cikis', [Member\AuthController::class, 'logout'])->name('member.logout');
});

// Management panel
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest:admin')->group(function () {
        Route::get('/giris', [Admin\AuthController::class, 'showLogin'])->name('login');
        Route::post('/giris', [Admin\AuthController::class, 'login'])->middleware('throttle:5,1');
    });

    Route::middleware(['auth:admin', 'admin.nav'])->group(function () {
        Route::get('/', Admin\DashboardController::class)->name('dashboard');
        Route::post('/cikis', [Admin\AuthController::class, 'logout'])->name('logout');
        Route::get('/ayarlar', [Admin\SettingsController::class, 'edit'])->name('settings.edit');
        Route::put('/ayarlar', [Admin\SettingsController::class, 'update'])->name('settings.update');
        Route::get('/hesabim', [Admin\AccountController::class, 'edit'])->name('account.edit');
        Route::put('/hesabim', [Admin\AccountController::class, 'update'])->name('account.update');

        Route::controller(Admin\ResourceController::class)->name('resources.')->group(function () {
            Route::get('/{resource}', 'index')->name('index');
            Route::get('/{resource}/yeni', 'create')->name('create');
            Route::post('/{resource}', 'store')->name('store');
            Route::get('/{resource}/{id}', 'edit')->whereNumber('id')->name('edit');
            Route::put('/{resource}/{id}', 'update')->whereNumber('id')->name('update');
            Route::delete('/{resource}/{id}', 'destroy')->whereNumber('id')->name('destroy');
        });
    });
});
