<?php

use Illuminate\Support\Facades\Route;

Route::get('carts/sidebar','CartController@sidebar');
Route::get('carts/add-coupon','CartController@addCoupon');

Route::get('carts','CartController@index');

Route::post('carts','CartController@addItem');
Route::patch('carts','CartController@updateItem');
Route::delete('carts/{stock}','CartController@destroyItem');




