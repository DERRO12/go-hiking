<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ResourceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

// ---------- Public site ----------
Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/about', [SiteController::class, 'about'])->name('about');
Route::get('/contact', [SiteController::class, 'contact'])->name('contact');
Route::post('/contact', [SiteController::class, 'contactStore'])->middleware('throttle:6,1')->name('contact.store');
Route::get('/faq', [SiteController::class, 'faq'])->name('faq');
Route::get('/gallery', [SiteController::class, 'gallery'])->name('gallery');
Route::get('/clubs', [SiteController::class, 'partners'])->name('partners');
Route::post('/clubs', [SiteController::class, 'partnerApply'])->middleware('throttle:6,1')->name('partners.apply');
Route::get('/journal', [SiteController::class, 'blog'])->name('blog');
Route::get('/journal/{post}', [SiteController::class, 'post'])->name('blog.show');
Route::get('/destinations', [SiteController::class, 'destinations'])->name('destinations');
Route::get('/destinations/{destination}', [SiteController::class, 'destination'])->name('destinations.show');
Route::post('/subscribe', [SiteController::class, 'subscribe'])->middleware('throttle:6,1')->name('subscribe');
Route::get('/p/{page}', [SiteController::class, 'page'])->name('page');

Route::get('/shop', [CatalogController::class, 'shop'])->name('shop');
Route::get('/shop/{product}', [CatalogController::class, 'product'])->name('product');
Route::get('/hire', [CatalogController::class, 'rentals'])->name('rentals');
Route::get('/trips', [CatalogController::class, 'trips'])->name('trips');
Route::get('/trips/{trip}', [CatalogController::class, 'trip'])->name('trip');
Route::get('/safaris', [CatalogController::class, 'safaris'])->name('safaris');
Route::get('/hikes', [CatalogController::class, 'hikes'])->name('hikes');
Route::get('/calendar', [CatalogController::class, 'calendar'])->name('calendar');
Route::get('/calendar.ics', [CatalogController::class, 'ics'])->name('calendar.ics');
Route::get('/inquire', [SiteController::class, 'inquire'])->name('inquire');
Route::post('/inquire', [SiteController::class, 'inquireStore'])->middleware('throttle:6,1')->name('inquire.store');
Route::get('/vehicles', [SiteController::class, 'vehicles'])->name('vehicles');
Route::get('/campsites',[CatalogController::class, 'campsites'])->name('campsites');
Route::get('/campsites/{campsite}', [CatalogController::class, 'campsite'])->name('campsite');

// ---------- Cart & checkout ----------
Route::get('/bag', [CartController::class, 'index'])->name('cart');
Route::post('/bag/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/bag/update', [CartController::class, 'update'])->name('cart.update');
Route::post('/bag/remove', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/bag/code', [CartController::class, 'applyCode'])->middleware('throttle:15,1')->name('cart.code');
Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout');
Route::post('/checkout', [CheckoutController::class, 'store'])->middleware('throttle:10,1')->name('checkout.store');
Route::get('/orders/{order}', [CheckoutController::class, 'order'])->name('orders.show');
Route::post('/orders/{order}/pay', [CheckoutController::class, 'retry'])->name('orders.pay');
Route::get('/payment/{provider}/callback', [CheckoutController::class, 'callback'])->name('payment.callback');
Route::match(['get', 'post'], '/payment/{provider}/ipn', [CheckoutController::class, 'ipn'])->name('payment.ipn');

// ---------- Auth ----------
Route::get('/auth/google', [\App\Http\Controllers\GoogleAuthController::class, 'redirect'])->name('auth.google');
Route::get('/auth/google/callback', [\App\Http\Controllers\GoogleAuthController::class, 'callback'])->name('auth.google.callback');
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:8,1');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:6,1');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ---------- Customer dashboard ----------
Route::middleware('auth')->prefix('account')->group(function () {
    Route::get('/', [AccountController::class, 'dashboard'])->name('account');
    Route::get('/profile', [AccountController::class, 'profile'])->name('account.profile');
    Route::post('/profile', [AccountController::class, 'updateProfile'])->name('account.profile.update');
});

// ---------- Admin ----------
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/orders', [AdminController::class, 'orders'])->name('orders');
    Route::get('/orders/{order}', [AdminController::class, 'order'])->name('orders.show');
    Route::post('/orders/{order}', [AdminController::class, 'updateOrder'])->name('orders.update');
    Route::post('/orders/{order}/paid', [AdminController::class, 'markPaid'])->name('orders.paid');
    Route::post('/orders/{order}/sms', [AdminController::class, 'resendSms'])->name('orders.sms');
    Route::get('/commissions', [AdminController::class, 'commissions'])->name('commissions');
    Route::post('/commissions/{club}/settle', [AdminController::class, 'settleCommission'])->name('commissions.settle');
    Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
    Route::post('/settings', [AdminController::class, 'saveSettings'])->name('settings.save');
    Route::get('/content', [AdminController::class, 'content'])->name('content');
    Route::post('/content', [AdminController::class, 'saveContent'])->name('content.save');
    Route::post('/content/reset', [AdminController::class, 'resetContent'])->name('content.reset');
    Route::get('/sms',[AdminController::class, 'sms'])->name('sms');
    Route::post('/sms', [AdminController::class, 'sendSms'])->name('sms.send');

    Route::get('/r/{resource}', [ResourceController::class, 'index'])->name('resource.index');
    Route::get('/r/{resource}/create', [ResourceController::class, 'create'])->name('resource.create');
    Route::post('/r/{resource}', [ResourceController::class, 'store'])->name('resource.store');
    Route::get('/r/{resource}/{id}/edit', [ResourceController::class, 'edit'])->name('resource.edit');
    Route::put('/r/{resource}/{id}', [ResourceController::class, 'update'])->name('resource.update');
    Route::delete('/r/{resource}/{id}', [ResourceController::class, 'destroy'])->name('resource.destroy');
});

// Uploaded files (admin photos, logos, banners). Streams from storage/app/public so uploads work
// on hosts where the public/storage symlink is blocked (cPanel returns 403 for it).
Route::get('/media/{path}', function (string $path) {
    abort_if(str_contains($path, '..') || str_starts_with($path, '.'), 404);
    $file = storage_path('app/public/'.$path);
    abort_unless(is_file($file), 404);

    return response()->file($file, ['Cache-Control' => 'public, max-age=2592000']);
})->where('path', '.*')->name('media');
