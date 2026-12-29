<?php

use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\MediaAssetController;
use App\Http\Controllers\Admin\MenuCategoryController;
use App\Http\Controllers\Admin\MenuItemController;
use App\Http\Controllers\Admin\PromotionController;
use App\Http\Controllers\Admin\ReservationController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\PromoPreviewController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\PublicReservationController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman Publik
|--------------------------------------------------------------------------
*/

Route::get('/', [PublicController::class, 'home'])->name('home');

Route::get('/promo/{promotion}/preview', [PromoPreviewController::class, 'show'])
    ->middleware('signed')
    ->name('promos.preview');

Route::post('/reservasi', [PublicReservationController::class, 'store'])
    ->middleware('throttle:reservations')
    ->name('reservations.store');

Route::get('/reservasi/konfirmasi/{reference}', [PublicReservationController::class, 'confirmation'])
    ->name('reservations.confirmation');

/*
|--------------------------------------------------------------------------
| Autentikasi CMS
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function (): void {
    Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/admin/login', [AuthController::class, 'login'])
        ->middleware('throttle:login')
        ->name('login.store');
});

Route::post('/admin/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Custom CMS (wajib login & akun aktif)
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->middleware(['auth', 'active'])->group(function (): void {
    Route::get('/', DashboardController::class)->name('dashboard');

    // Menu: Staff & Owner boleh melihat daftar dan quick toggle stok.
    Route::get('menu', [MenuItemController::class, 'index'])->name('menu.index');
    Route::patch('menu/{menuItem}/stock-status', [MenuItemController::class, 'toggleStock'])->name('menu.stock');

    // Konten (khusus Owner): CRUD menu, kategori, promo, galeri, testimoni.
    Route::middleware('can:manage-content')->group(function (): void {
        Route::get('menu/create', [MenuItemController::class, 'create'])->name('menu.create');
        Route::post('menu', [MenuItemController::class, 'store'])->name('menu.store');
        Route::get('menu/{menuItem}/edit', [MenuItemController::class, 'edit'])->name('menu.edit');
        Route::put('menu/{menuItem}', [MenuItemController::class, 'update'])->name('menu.update');
        Route::delete('menu/{menuItem}', [MenuItemController::class, 'destroy'])->name('menu.destroy');
        Route::patch('menu/{menuItem}/restore', [MenuItemController::class, 'restore'])->withTrashed()->name('menu.restore');
        Route::delete('menu/{menuItem}/force', [MenuItemController::class, 'forceDelete'])->withTrashed()->name('menu.force-delete');

        Route::get('kategori', [MenuCategoryController::class, 'index'])->name('categories.index');
        Route::get('kategori/create', [MenuCategoryController::class, 'create'])->name('categories.create');
        Route::post('kategori', [MenuCategoryController::class, 'store'])->name('categories.store');
        Route::get('kategori/{category}/edit', [MenuCategoryController::class, 'edit'])->name('categories.edit');
        Route::put('kategori/{category}', [MenuCategoryController::class, 'update'])->name('categories.update');
        Route::delete('kategori/{category}', [MenuCategoryController::class, 'destroy'])->name('categories.destroy');

        Route::get('promo', [PromotionController::class, 'index'])->name('promotions.index');
        Route::get('promo/create', [PromotionController::class, 'create'])->name('promotions.create');
        Route::post('promo', [PromotionController::class, 'store'])->name('promotions.store');
        Route::get('promo/{promotion}/edit', [PromotionController::class, 'edit'])->name('promotions.edit');
        Route::put('promo/{promotion}', [PromotionController::class, 'update'])->name('promotions.update');
        Route::delete('promo/{promotion}', [PromotionController::class, 'destroy'])->name('promotions.destroy');

        Route::get('galeri', [GalleryController::class, 'index'])->name('galleries.index');
        Route::post('galeri', [GalleryController::class, 'store'])->name('galleries.store');
        Route::get('galeri/{gallery}/edit', [GalleryController::class, 'edit'])->name('galleries.edit');
        Route::put('galeri/{gallery}', [GalleryController::class, 'update'])->name('galleries.update');
        Route::delete('galeri/{gallery}', [GalleryController::class, 'destroy'])->name('galleries.destroy');

        Route::get('testimoni', [TestimonialController::class, 'index'])->name('testimonials.index');
        Route::post('testimoni', [TestimonialController::class, 'store'])->name('testimonials.store');
        Route::get('testimoni/{testimonial}/edit', [TestimonialController::class, 'edit'])->name('testimonials.edit');
        Route::put('testimoni/{testimonial}', [TestimonialController::class, 'update'])->name('testimonials.update');
        Route::delete('testimoni/{testimonial}', [TestimonialController::class, 'destroy'])->name('testimonials.destroy');
    });

    // Reservasi (Staff & Owner).
    Route::get('reservasi', [ReservationController::class, 'index'])->name('reservations.index');
    Route::get('reservasi/{reservation}', [ReservationController::class, 'show'])->name('reservations.show');
    Route::patch('reservasi/{reservation}/status', [ReservationController::class, 'updateStatus'])->name('reservations.status');
    Route::patch('reservasi/{reservation}/internal-note', [ReservationController::class, 'updateInternalNote'])->name('reservations.note');

    // Owner only: Site Settings, Media Library, Akun Staf, Audit Log.
    Route::middleware('can:manage-site-settings')->group(function (): void {
        Route::get('pengaturan', [SettingsController::class, 'edit'])->name('settings.edit');
        Route::put('pengaturan', [SettingsController::class, 'update'])->name('settings.update');
    });

    Route::middleware('can:manage-media')->group(function (): void {
        Route::get('media', [MediaAssetController::class, 'index'])->name('media.index');
        Route::post('media', [MediaAssetController::class, 'store'])->name('media.store');
        Route::get('media/{media}/edit', [MediaAssetController::class, 'edit'])->name('media.edit');
        Route::put('media/{media}', [MediaAssetController::class, 'update'])->name('media.update');
        Route::delete('media/{media}', [MediaAssetController::class, 'destroy'])->name('media.destroy');
    });

    Route::middleware('can:manage-users')->group(function (): void {
        Route::get('akun', [UserController::class, 'index'])->name('users.index');
        Route::post('akun', [UserController::class, 'store'])->name('users.store');
        Route::get('akun/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('akun/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('akun/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    });

    Route::middleware('can:view-audit-logs')->group(function (): void {
        Route::get('audit-log', [AuditLogController::class, 'index'])->name('audit-logs.index');
    });
});
