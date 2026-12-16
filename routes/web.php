<?php

use App\Http\Middleware\SetLocale;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')
    ->middleware(SetLocale::class)
    ->name('home');
