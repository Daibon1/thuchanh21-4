<?php

use App\Http\Controllers\SocialAuthController;

Route::get('/login', fn() => view('auth.login'))->name('login');

Route::get('/auth/{provider}/redirect', [SocialAuthController::class, 'redirect'])->name('social.redirect');
Route::get('/auth/{provider}/callback', [SocialAuthController::class, 'callback'])->name('social.callback');
Route::post('/logout', [SocialAuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->get('/dashboard', fn() => view('dashboard'));