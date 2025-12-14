<?php

use Illuminate\Support\Facades\Route;

Route::get('category/{link}','CategoryController@show');
Route::get('categories','CategoryController@index');

