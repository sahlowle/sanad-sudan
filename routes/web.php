<?php

use App\Http\Controllers\AuthUiController;
use App\Http\Controllers\PortalController;
use Illuminate\Support\Facades\Route;

Route::get('/language/{locale}', function (string $locale) {
    if (in_array($locale, ['ar', 'en'], true)) {
        session(['locale' => $locale]);
    }

    return back();
})->name('locale.switch');

Route::get('/', [AuthUiController::class, 'login'])->name('home');
Route::get('/login', [AuthUiController::class, 'login'])->name('login');

Route::controller(PortalController::class)->group(function (): void {
    Route::get('/dashboard', 'dashboard')->name('dashboard');
    Route::get('/bonds', 'bondsApproval')->name('bonds.approval');
    Route::get('/bonds/issued', 'bondsIssued')->name('bonds.issued');
    Route::get('/finance', 'finance')->name('finance');
    Route::get('/profile', 'profile')->name('profile');
    Route::get('/legal-support', 'legalSupport')->name('legal-support');
    Route::get('/contracts', 'contracts')->name('contracts');

    Route::get('/bonds/create', 'createBondType')->name('bonds.create.type');
    Route::get('/bonds/create/details', 'createBondDetails')->name('bonds.create.details');
    Route::get('/bonds/create/issuer', 'createBondIssuer')->name('bonds.create.issuer');
    Route::get('/bonds/create/verification', 'createBondVerification')->name('bonds.create.verification');
    Route::get('/bonds/create/review', 'createBondReview')->name('bonds.create.review');
});
