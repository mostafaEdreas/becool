<?php

use Illuminate\Support\Facades\Route;

Route::resource('/categories', 'CategoryController')->except(['show']);
Route::get('/categories/export', 'CategoryController@export');
Route::post('/categories/import', 'CategoryController@import');
