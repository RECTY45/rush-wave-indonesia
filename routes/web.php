<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', App\Livewire\Landing\Index::class)->name('landing.home');
Route::get('/produk', App\Livewire\Landing\Product::class)->name('landing.product');
Route::get('/produk/{slug}', App\Livewire\Landing\Detail::class)->name('landing.detail');
Route::get('/checkout', App\Livewire\Landing\Checkout::class)->name('landing.checkout');
Route::get('/dukungan', App\Livewire\Landing\Support::class)->name('landing.support');

Route::middleware('auth', 'verified', 'force.logout')
    ->namespace('App\Livewire')
    ->group(function () {

        /**
         * beranda / home
         */
        Route::get('beranda', Home\Index::class)
            ->name('home')
            ->middleware('roles:developer,superadmin,admin,user');


        /**
         * pengaturan / setting
         */
        Route::prefix('pengaturan')
            ->name('setting.')
            ->middleware('roles:developer,superadmin,admin,user')
            ->group(function () {
                Route::redirect('/', 'pengaturan/aplikasi');

                /**1
                 * profil / profile
                 */
                Route::prefix('profil')->name('profile.')->group(function () {
                    Route::get('/', Setting\Profile\Index::class)->name('index');
                });

                /**
                 * akun / account
                 */
                Route::prefix('akun')->name('account.')->group(function () {
                    Route::get('/', Setting\Account\Index::class)->name('index');
                });
            });

        // Admin Routes
        Route::middleware(['roles:developer,superadmin,admin'])->prefix('admin')->name('admin.')->group(function () {
            // User Management
            Route::get('/user', Admin\User\Index::class)->name('user.index');
            Route::get('/user/create', Admin\User\Form::class)->name('user.create');
            Route::get('/user/{id}/edit', Admin\User\Form::class)->name('user.edit');

            // Category Management
            Route::get('/category', Admin\Category\Index::class)->name('category.index');
            Route::get('/category/create', Admin\Category\Form::class)->name('category.create');
            Route::get('/category/{id}/edit', Admin\Category\Form::class)->name('category.edit');

            // Product Management
            Route::get('/product', Admin\Product\Index::class)->name('product.index');
            Route::get('/product/create', Admin\Product\Form::class)->name('product.create');
            Route::get('/product/{id}/edit', Admin\Product\Form::class)->name('product.edit');
            Route::get('/product/{id}', Admin\Product\Show::class)->name('product.show');

            // Store Settings
            Route::get('/setting/store', Admin\Setting\StoreIndex::class)->name('setting.store.index');
        });
    });
