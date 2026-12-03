<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'home');
Route::view('/students', 'students');
Route::view('/courses', 'courses');