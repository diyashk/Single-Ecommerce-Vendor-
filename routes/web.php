<?php

use App\Http\Controllers\Admin\BrandController as AdminBrandController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\CustomerController as AdminCustomerController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\NcmOrderController as AdminNcmOrderController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Admin\SettingsController as AdminSettingsController;
use App\Http\Controllers\ComparisonController;
use App\Http\Controllers\Customer\CategoryController;
use App\Http\Controllers\Customer\CustomerAddressController;
use App\Http\Controllers\Customer\CustomerCartController;
use App\Http\Controllers\Customer\CustomerCheckoutController;
use App\Http\Controllers\Customer\CustomerDashboardController;
use App\Http\Controllers\Customer\CustomerOrderController;
use App\Http\Controllers\Customer\CustomerProductController;
use App\Http\Controllers\Customer\CustomerProfileController;
use App\Http\Controllers\Customer\CustomerSettingsController;
use App\Http\Controllers\Customer\CustomerWishlistController;
use App\Http\Controllers\Customer\EsewaController;
use App\Http\Controllers\Customer\HomeController;
use App\Http\Controllers\Customer\KhaltiController;
use App\Http\Controllers\Customer\ReviewController as CustomerReviewController;
use App\Http\Controllers\Customer\SearchController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Webhook\NcmWebhookController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/dashboard', function () {
    return match (auth()->user()->role) {
        'admin' => redirect()->route('admin.dashboard'),
        default => view('dashboard'),
    };
})->middleware(['auth', 'verified'])->name('dashboard');

Route::post('/webhooks/ncm/status', [NcmWebhookController::class, 'status'])->name('webhooks.ncm.status');

Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
    ->middleware(['auth', 'role:admin'])->name('admin.dashboard');

Route::middleware(['auth', 'active', 'role:admin', 'auth.session'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('profile', [AdminProfileController::class, 'show'])->name('profile');
    Route::patch('profile', [AdminProfileController::class, 'update'])->name('profile.update');
    Route::patch('profile/password', [AdminProfileController::class, 'updatePassword'])->name('profile.password');

    Route::get('settings', [AdminSettingsController::class, 'edit'])->name('settings');
    Route::patch('settings', [AdminSettingsController::class, 'update'])->name('settings.update');
    Route::post('settings/logout-others', [AdminSettingsController::class, 'logoutOtherDevices'])->name('settings.logout-others');
    Route::post('settings/clear-cache', [AdminSettingsController::class, 'clearCache'])->name('settings.clear-cache');
    Route::post('settings/reset', [AdminSettingsController::class, 'resetSettings'])->name('settings.reset');
    Route::post('settings/ncm/register-webhook', [AdminSettingsController::class, 'registerNcmWebhook'])->name('settings.ncm.register-webhook');
    Route::post('settings/ncm/test-webhook', [AdminSettingsController::class, 'testNcmWebhook'])->name('settings.ncm.test-webhook');

    Route::get('customers', [AdminCustomerController::class, 'index'])->name('customers.index');
    Route::get('customers/{customer}', [AdminCustomerController::class, 'show'])->name('customers.show');
    Route::patch('customers/{customer}/status', [AdminCustomerController::class, 'toggleStatus'])->name('customers.status');

    Route::resource('categories', AdminCategoryController::class)->except(['show']);

    // Brands
    Route::get('brands', [AdminBrandController::class, 'index'])->name('brands.index');
    Route::get('brands/create', [AdminBrandController::class, 'create'])->name('brands.create');
    Route::post('brands', [AdminBrandController::class, 'store'])->name('brands.store');
    Route::get('brands/{brand}/edit', [AdminBrandController::class, 'edit'])->name('brands.edit');
    Route::put('brands/{brand}', [AdminBrandController::class, 'update'])->name('brands.update');
    Route::delete('brands/{brand}', [AdminBrandController::class, 'destroy'])->name('brands.destroy');
    Route::patch('brands/{brand}/toggle', [AdminBrandController::class, 'toggleActive'])->name('brands.toggle');

    Route::get('products', [AdminProductController::class, 'index'])->name('products.index');
    Route::get('products/create', [AdminProductController::class, 'create'])->name('products.create');
    Route::post('products', [AdminProductController::class, 'store'])->name('products.store');
    Route::get('products/{product}/edit', [AdminProductController::class, 'edit'])->name('products.edit');
    Route::put('products/{product}', [AdminProductController::class, 'update'])->name('products.update');
    Route::delete('products/{product}', [AdminProductController::class, 'destroy'])->name('products.destroy');
    Route::patch('products/{product}/toggle', [AdminProductController::class, 'toggleActive'])->name('products.toggle');
    Route::post('products/{product}/duplicate', [AdminProductController::class, 'duplicate'])->name('products.duplicate');
    Route::post('products/actions/bulk-delete', [AdminProductController::class, 'bulkDelete'])->name('products.bulk-delete');
    Route::post('products/actions/bulk-update', [AdminProductController::class, 'bulkUpdate'])->name('products.bulk-update');

    Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::get('orders/{order}/invoice', [AdminOrderController::class, 'invoice'])->name('orders.invoice');
    Route::get('orders/{order}/invoice/download', [AdminOrderController::class, 'invoiceDownload'])->name('orders.invoice-download');

    Route::post('orders/{order}/ncm/shipment', [AdminNcmOrderController::class, 'createShipment'])->name('orders.ncm.shipment');
    Route::post('orders/{order}/ncm/refresh', [AdminNcmOrderController::class, 'refreshStatus'])->name('orders.ncm.refresh');
    Route::get('orders/{order}/ncm/track', [AdminNcmOrderController::class, 'track'])->name('orders.ncm.track');
    Route::post('orders/{order}/ncm/comment', [AdminNcmOrderController::class, 'addComment'])->name('orders.ncm.comment');
    Route::post('orders/{order}/ncm/return', [AdminNcmOrderController::class, 'returnOrder'])->name('orders.ncm.return');
    Route::post('orders/{order}/ncm/redirect', [AdminNcmOrderController::class, 'redirectOrder'])->name('orders.ncm.redirect');
    Route::post('orders/{order}/ncm/exchange', [AdminNcmOrderController::class, 'exchangeOrder'])->name('orders.ncm.exchange');
    Route::get('orders/{order}/ncm/label', [AdminNcmOrderController::class, 'printLabel'])->name('orders.ncm.label');

    Route::get('reviews', [AdminReviewController::class, 'index'])->name('reviews.index');
    Route::get('reviews/{review}', [AdminReviewController::class, 'show'])->name('reviews.show');
    Route::put('reviews/{review}/status', [AdminReviewController::class, 'updateStatus'])->name('reviews.status');
    Route::delete('reviews/{review}', [AdminReviewController::class, 'destroy'])->name('reviews.destroy');

});

Route::get('/shop', [CustomerProductController::class, 'index'])->name('shop');
Route::get('/shop/{product:slug}', [CustomerProductController::class, 'show'])->name('shop.show');
Route::get('/search', [SearchController::class, 'index'])->name('search');
Route::get('/categories', [CategoryController::class, 'index'])->name('categories');
Route::get('/categories/{category}', [CategoryController::class, 'show'])->name('categories.show');

// Comparison
Route::get('/compare', [ComparisonController::class, 'index'])->name('compare');
Route::get('/compare/products', [ComparisonController::class, 'products'])->name('compare.products');
Route::post('/compare/add', [ComparisonController::class, 'add'])->name('compare.add');
Route::post('/compare/remove', [ComparisonController::class, 'remove'])->name('compare.remove');
Route::get('/compare/clear', [ComparisonController::class, 'clear'])->name('compare.clear');
Route::get('/compare/count', [ComparisonController::class, 'count'])->name('compare.count');

Route::middleware(['auth', 'active', 'role:customer'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/dashboard', [CustomerDashboardController::class, 'index'])->name('dashboard');

    Route::get('/products', [CustomerProductController::class, 'index'])->name('products');
    Route::get('/products/{product}', [CustomerProductController::class, 'show'])->name('products.show');

    Route::get('/cart', [CustomerCartController::class, 'index'])->name('cart');
    Route::post('/cart', [CustomerCartController::class, 'store'])->name('cart.store');
    Route::delete('/cart/clear', [CustomerCartController::class, 'clear'])->name('cart.clear');
    Route::patch('/cart/{cartItem}', [CustomerCartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{cartItem}', [CustomerCartController::class, 'destroy'])->name('cart.destroy');

    Route::get('/orders', [CustomerOrderController::class, 'index'])->name('orders');
    Route::get('/checkout', [CustomerCheckoutController::class, 'create'])->name('checkout');
    Route::post('/orders/checkout', [CustomerOrderController::class, 'checkout'])->name('orders.checkout');
    Route::get('/orders/{order}', [CustomerOrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}/cancel', [CustomerOrderController::class, 'cancel'])->name('orders.cancel');
    Route::patch('/orders/{order}/location', [CustomerOrderController::class, 'updateLocation'])->name('orders.location');
    Route::patch('/orders/{order}/phone', [CustomerOrderController::class, 'updatePhone'])->name('orders.phone');
    Route::delete('/orders/{order}', [CustomerOrderController::class, 'destroy'])->name('orders.destroy');
    Route::get('/orders/{order}/invoice', [CustomerOrderController::class, 'invoice'])->name('orders.invoice');
    Route::get('/orders/{order}/invoice/download', [CustomerOrderController::class, 'invoiceDownload'])->name('orders.invoice-download');

    Route::get('/esewa/pay/{order}', [EsewaController::class, 'pay'])->name('esewa.pay');
    Route::get('/esewa/success', [EsewaController::class, 'success'])->name('esewa.success');
    Route::get('/esewa/failure', [EsewaController::class, 'failure'])->name('esewa.failure');
    Route::get('/esewa/result/{order}', [EsewaController::class, 'result'])->name('esewa.result');

    Route::get('/khalti/pay/{order}', [KhaltiController::class, 'pay'])->name('khalti.pay');
    Route::get('/khalti/callback', [KhaltiController::class, 'callback'])->name('khalti.callback');
    Route::get('/khalti/result/{order}', [KhaltiController::class, 'result'])->name('khalti.result');

    Route::get('/wishlist', [CustomerWishlistController::class, 'index'])->name('wishlist');
    Route::post('/wishlist/toggle', [CustomerWishlistController::class, 'toggle'])->name('wishlist.toggle');
    Route::delete('/wishlist/{wishlist}', [CustomerWishlistController::class, 'destroy'])->name('wishlist.destroy');

    Route::get('/profile', [CustomerProfileController::class, 'edit'])->name('profile');
    Route::patch('/profile', [CustomerProfileController::class, 'update'])->name('profile.update');

    Route::get('/settings', [CustomerSettingsController::class, 'index'])->name('settings');
    Route::patch('/settings', [CustomerSettingsController::class, 'update'])->name('settings.update');

    Route::get('/addresses', [CustomerAddressController::class, 'index'])->name('addresses');
    Route::post('/addresses', [CustomerAddressController::class, 'store'])->name('addresses.store');
    Route::patch('/addresses/{address}', [CustomerAddressController::class, 'update'])->name('addresses.update');
    Route::post('/addresses/{address}/default', [CustomerAddressController::class, 'setDefault'])->name('addresses.default');
    Route::delete('/addresses/{address}', [CustomerAddressController::class, 'destroy'])->name('addresses.destroy');

    Route::post('/reviews', [CustomerReviewController::class, 'store'])->name('reviews.store');
    Route::put('/reviews/{review}', [CustomerReviewController::class, 'update'])->name('reviews.update');
    Route::delete('/reviews/{review}', [CustomerReviewController::class, 'destroy'])->name('reviews.destroy');
});

Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
