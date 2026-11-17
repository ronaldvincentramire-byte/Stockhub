<?php

use Illuminate\Support\Facades\Route;

Auth::routes();

Route::middleware(['auth'])->group(function () {
    // Enter your routes here:

    Route::livewire('/', 'home')->name('home');
});

