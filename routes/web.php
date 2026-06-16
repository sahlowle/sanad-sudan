<?php

use App\Http\Controllers\AuthUiController;
use App\Http\Controllers\BondController;
use App\Http\Controllers\PortalController;
use Illuminate\Support\Facades\Route;

Route::get('/language/{locale}', function (string $locale) {
    if (in_array($locale, ['ar', 'en'], true)) {
        session(['locale' => $locale]);
    }

    return back();
})->name('locale.switch');

Route::get('/', [AuthUiController::class, 'loginView'])->name('home');
Route::get('/login', [AuthUiController::class, 'loginView'])->name('login');
Route::post('/login', [AuthUiController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthUiController::class, 'logout'])->name('logout');

Route::middleware('auth')->controller(PortalController::class)->group(function (): void {
    Route::get('/dashboard', 'dashboard')->name('dashboard');
    Route::get('/finance', 'finance')->name('finance');
    Route::get('/profile', 'profile')->name('profile');
    Route::put('/profile', 'updateProfile')->name('profile.update');
    Route::get('/legal-support', 'legalSupport')->name('legal-support');
    Route::get('/contracts', 'contracts')->name('contracts');
});

Route::middleware('auth')->controller(BondController::class)->group(function (): void {
    Route::get('/bonds', 'approval')->name('bonds.approval');
    Route::get('/bonds/issued', 'issued')->name('bonds.issued');
    Route::get('/bonds/created', 'created')->name('bonds.created');
    Route::get('/bonds/{bond}/approval', 'approvalDetails')->name('bonds.approval.show');
    Route::patch('/bonds/{bond}/approve', 'approve')->name('bonds.approve');
    Route::patch('/bonds/{bond}/paid', 'markPaid')->name('bonds.paid');
    Route::get('/bonds/create', 'createType')->name('bonds.create.type');
    Route::get('/bonds/create/details', 'createDetails')->name('bonds.create.details');
    Route::post('/bonds/create/details', 'storeDetails')->name('bonds.create.details.store');
    Route::get('/bonds/create/issuer', 'createIssuer')->name('bonds.create.issuer');
    Route::post('/bonds/create/issuer', 'storeIssuer')->name('bonds.create.issuer.store');
    Route::get('/bonds/create/review', 'createReview')->name('bonds.create.review');
    Route::post('/bonds/create/review', 'store')->name('bonds.create.store');
});
