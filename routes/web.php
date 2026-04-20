<?php

use App\Livewire\Store\CatalogIndex;
use App\Livewire\Store\ProductShow;
use App\Livewire\Store\CartPage;
use App\Livewire\Store\CheckoutPage;
use App\Livewire\Seller\OrdersIndex;
use App\Livewire\Seller\OrderShow;
use App\Livewire\Admin\OrdersIndex as AdminOrdersIndex;
use App\Livewire\Admin\PaymentsIndex;
use App\Livewire\Admin\DispatchesIndex;
use App\Livewire\Admin\ProductsIndex;
use App\Livewire\Admin\CategoriesIndex;
use App\Livewire\Admin\BranchesIndex;
use App\Livewire\Admin\InventoryIndex;
use App\Livewire\Admin\UsersIndex;
use App\Livewire\Admin\BannersIndex;
use App\Livewire\Admin\PromotionsIndex;
use App\Livewire\Admin\PriceManagementIndex;
use App\Livewire\Admin\PriceAuthorizationsIndex;
use App\Livewire\Admin\ReportsIndex;
use App\Livewire\Admin\SettingsIndex;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', CatalogIndex::class)->name('store.home');
Route::get('/products/{product:slug}', ProductShow::class)->name('store.products.show');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', function () {
        $user = Auth::user();

        if ($user?->hasRole('admin')) {
            return redirect()->route('admin.dashboard');
        }

        if ($user?->hasRole('seller')) {
            return redirect()->route('seller.dashboard');
        }

        return view('dashboard');
    })->name('dashboard');

    Route::view('profile', 'profile')
        ->name('profile');

    Route::middleware('seller')->group(function () {
        Route::get('/cart', CartPage::class)->name('seller.cart');
        Route::get('/checkout', CheckoutPage::class)->name('seller.checkout');
        Route::get('/seller/orders', OrdersIndex::class)->name('seller.orders.index');
        Route::get('/seller/orders/{order}', OrderShow::class)->name('seller.orders.show');
    });

    Route::prefix('admin')->middleware('admin')->group(function () {
        Route::view('/', 'admin.dashboard')->name('admin.dashboard');
        Route::get('/categories', CategoriesIndex::class)->name('admin.categories.index');
        Route::get('/products', ProductsIndex::class)->name('admin.products.index');
        Route::get('/branches', BranchesIndex::class)->name('admin.branches.index');
        Route::get('/inventory', InventoryIndex::class)->name('admin.inventory.index');
        Route::get('/users', UsersIndex::class)->name('admin.users.index');
        Route::get('/banners', BannersIndex::class)->name('admin.banners.index');
        Route::get('/promotions', PromotionsIndex::class)->name('admin.promotions.index');
        Route::get('/price-management', PriceManagementIndex::class)->name('admin.price-management.index');
        Route::get('/price-authorizations', PriceAuthorizationsIndex::class)->name('admin.price-authorizations.index');
        Route::get('/reports', ReportsIndex::class)->name('admin.reports.index');
        Route::get('/orders', AdminOrdersIndex::class)->name('admin.orders.index');
        Route::get('/payments', PaymentsIndex::class)->name('admin.payments.index');
        Route::get('/dispatches', DispatchesIndex::class)->name('admin.dispatches.index');
        Route::get('/settings', SettingsIndex::class)->name('admin.settings');
    });

    Route::prefix('seller')->middleware('seller')->group(function () {
        Route::view('/', 'seller.dashboard')->name('seller.dashboard');
    });

});

require __DIR__.'/auth.php';
