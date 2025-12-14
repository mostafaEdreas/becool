<?php

use Illuminate\Support\Facades\Route;

Route::get('brand/{link}','BrandController@show');
Route::get('brands','BrandController@index');

