<?php

use App\Livewire\Dashboard\Pages\Brand\Index as IndexBrand;
use App\Livewire\Dashboard\Pages\Car\Index as IndexCar;
use App\Livewire\Dashboard\Pages\Review\Index as IndexReview;
use App\Livewire\Dashboard\Pages\Booking\Index as IndexBooking;
use App\Livewire\Dashboard\Pages\Promo\Index as IndexPromo;
use App\Livewire\Dashboard\Pages\User\Index as IndexUser;
use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use App\Livewire\Settings\TwoFactor;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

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

        Route::prefix('brand')->name('brand.')->group(function () {
            Route::get('/', IndexBrand::class)->name('index');
        });

        Route::prefix('car')->name('car.')->group(function () {
            Route::get('/', IndexCar::class)->name('index');
        });

        Route::prefix('booking')->name('booking.')->group(function () {
            Route::get('/', IndexBooking::class)->name('index');
        });

        Route::prefix('user')->name('user.')->group(function () {
            Route::get('/', IndexUser::class)->name('index');
        });

        Route::prefix('review')->name('review.')->group(function () {
            Route::get('/', IndexReview::class)->name('index');
        });

        Route::prefix('promo')->name('promo.')->group(function () {
            Route::get('/', IndexPromo::class)->name('index');
        });
    });
});
