<?php

use App\Livewire\Dashboard\Index as DashboardIndex;
use App\Livewire\Dashboard\Pages\Brand\Index as IndexBrand;
use App\Livewire\Dashboard\Pages\Car\Index as IndexCar;
use App\Livewire\Dashboard\Pages\Review\Index as IndexReview;
use App\Livewire\Dashboard\Pages\Booking\Index as IndexBooking;
use App\Livewire\Dashboard\Pages\Car\CreateCar;
use App\Livewire\Dashboard\Pages\Car\DetailCar;
use App\Livewire\Dashboard\Pages\Payment\DetailPayment;
use App\Livewire\Dashboard\Pages\Payment\Index as PaymentIndex;
use App\Livewire\Dashboard\Pages\Promo\Index as IndexPromo;
use App\Livewire\Dashboard\Pages\User\Index as IndexUser;
use App\Livewire\Dashboard\Pages\User\UserDocument;
use App\Livewire\General\Booking\BookingDetail;
use App\Livewire\General\Pages\CarDetail\Index as CarDetailIndex;
use App\Livewire\General\Pages\CarList\Index as CarListIndex;
use App\Livewire\General\Pages\Home\Index;
use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use App\Livewire\Settings\TwoFactor;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;

Route::get('/', Index::class)->name('home');

Route::get('dashboard', DashboardIndex::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');


Route::prefix('car')->name('car.')->group(function () {
    Route::get('/', CarListIndex::class)->name('list');
    Route::get('{slug}', CarDetailIndex::class)->name('detail');
});
Route::prefix('booking')->name('booking.')->group(function () {
    // Route::get('/', CarListIndex::class)->name('list');
    Route::get('{booking_id}', BookingDetail::class)->name('detail');
});

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Route::get('settings/profile', Profile::class)->name('profile.edit');
    Route::get('settings/password', Password::class)->name('user-password.edit');
    Route::get('settings/appearance', Appearance::class)->name('appearance.edit');

    Route::get('settings/two-factor', TwoFactor::class)
        ->middleware(
            when(
                Features::canManageTwoFactorAuthentication()
                    && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
                ['password.confirm'],
                [],
            ),
        )
        ->name('two-factor.show');
    Route::prefix('dashboard')->name('dashboard.')->group(function () {
        Route::middleware(['auth', 'admin'])->group(function () {
            Route::prefix('brand')->name('brand.')->group(function () {
                Route::get('/', IndexBrand::class)->name('index');
            });

            Route::prefix('car')->name('car.')->group(function () {
                Route::get('/', IndexCar::class)->name('index');
                Route::get('/create', CreateCar::class)->name('create');
                Route::get('/{slug}', DetailCar::class)->name('detail');
            });

            Route::prefix('booking')->name('booking.')->group(function () {
                Route::get('/', IndexBooking::class)->name('index');
            });

            Route::prefix('review')->name('review.')->group(function () {
                Route::get('/', IndexReview::class)->name('index');
            });

            Route::prefix('promo')->name('promo.')->group(function () {
                Route::get('/', IndexPromo::class)->name('index');
            });
        });


        Route::prefix('user')->name('user.')->group(function () {
            Route::get('/', IndexUser::class)->name('index')->middleware('admin');
            Route::get('/document/{id?}', UserDocument::class)->name('document');
        });

        Route::prefix('payment')->name('payment.')->group(function () {
            Route::get('/', PaymentIndex::class)->name('index')->middleware('admin');
            Route::get('/{trasaction_id}', DetailPayment::class)->name('detail');
        });
    });
});
