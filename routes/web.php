<?php
use Illuminate\Support\Facades\Route;


Route::livewire('/', 'pages::welcome')->name('home');

Route::get('/login-google', function () {
    return Socialite::driver('google')->redirect();
})->name('auth.google');

Route::livewire('/google-callback', "pages::google-callback");

Route::livewire('/dashboard', 'pages::dashboard')->name('dashboard');