<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ManualNotaController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\CatalogueController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\StorefrontController;
use Illuminate\Support\Facades\Route;

// Public Storefront & SEO
Route::get('/', [StorefrontController::class, 'index'])->name('storefront.index');
Route::get('/produk/{product}', [StorefrontController::class, 'showProduct'])->name('storefront.product');
Route::get('/katalog/majalah', [CatalogueController::class, 'magazine'])->name('catalogue.magazine');
Route::post('/pesanan', [OrderController::class, 'store'])->name('orders.store');
Route::get('/nota/{invoiceNumber}', [OrderController::class, 'showNota'])->name('nota.show');

Route::get('/robots.txt', [SeoController::class, 'robots'])->name('seo.robots');
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('seo.sitemap');

// Admin Authentication
Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.post');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

// Protected Admin Panel
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/pesanan', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::patch('/pesanan/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');
    Route::delete('/pesanan/{order}', [AdminOrderController::class, 'destroy'])->name('orders.destroy');

    Route::get('/nota-manual/buat', [ManualNotaController::class, 'create'])->name('manual-nota.create');
    Route::post('/nota-manual', [ManualNotaController::class, 'store'])->name('manual-nota.store');
    Route::get('/nota-manual/{order}/edit', [ManualNotaController::class, 'edit'])->name('manual-nota.edit');
    Route::put('/nota-manual/{order}', [ManualNotaController::class, 'update'])->name('manual-nota.update');

    Route::resource('produk', AdminProductController::class)
        ->parameters(['produk' => 'product'])
        ->names('products')
        ->except(['show']);

    Route::get('/katalog', [CatalogueController::class, 'generator'])->name('catalogue.index');

    Route::get('/pengaturan', [AdminSettingController::class, 'edit'])->name('settings.edit');
    Route::put('/pengaturan', [AdminSettingController::class, 'update'])->name('settings.update');
});
