<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

// Design system preview: all base components on one page.
Route::view('/ui', 'ui')->name('ui');
