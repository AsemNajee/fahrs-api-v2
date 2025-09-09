<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'profile');

Route::view('/login', 'login');
Route::view('/register', 'register');
