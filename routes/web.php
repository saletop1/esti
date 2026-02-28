<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TestimonialController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\TestimonialController as AdminTestimonialController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;

// =================== ROUTES PUBLIK ===================
// Halaman-halaman yang dapat diakses tanpa login
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/products', [ProductController::class, 'index'])->name('products');
Route::get('/product/{product:slug}', [ProductController::class, 'show'])->name('product.show');
Route::get('/testimonials', [TestimonialController::class, 'index'])->name('testimonials');
Route::post('/testimonials', [TestimonialController::class, 'store'])->name('testimonials.store');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::get('/sitemap.xml', [SitemapController::class, 'index']);

// =================== ROUTES DASHBOARD ===================
// Route ini digunakan oleh Breeze sebagai redirect setelah login
Route::get('/dashboard', function () {
    if (auth()->check() && auth()->user()->is_admin) {
        return redirect()->route('admin.products.index'); // Admin ke panel
    }
    return redirect()->route('home'); // User biasa ke home
})->middleware(['auth'])->name('dashboard');

// =================== ROUTES ADMIN ===================
// Hanya untuk user yang sudah login dan memiliki is_admin = true
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Manajemen Produk (CRUD)
    Route::resource('products', AdminProductController::class);

    // Manajemen Testimoni
    Route::get('testimonials', [AdminTestimonialController::class, 'index'])->name('testimonials.index');
    Route::post('testimonials/{testimonial}/approve', [AdminTestimonialController::class, 'approve'])->name('testimonials.approve');
    Route::delete('testimonials/{testimonial}', [AdminTestimonialController::class, 'destroy'])->name('testimonials.destroy');

    // Manajemen Galeri
    Route::get('galleries', [AdminGalleryController::class, 'index'])->name('galleries.index');
    Route::post('galleries', [AdminGalleryController::class, 'store'])->name('galleries.store');
    Route::post('galleries/order', [AdminGalleryController::class, 'updateOrder'])->name('galleries.order');
    Route::delete('galleries/{gallery}', [AdminGalleryController::class, 'destroy'])->name('galleries.destroy');

    // Pengaturan Kontak
    Route::get('settings', [AdminSettingController::class, 'index'])->name('settings.index');
    Route::post('settings', [AdminSettingController::class, 'update'])->name('settings.update');
});

// =================== ROUTES AUTENTIKASI ===================
// Memuat semua rute dari Laravel Breeze (login, register, logout, profile, dll.)
require __DIR__.'/auth.php';