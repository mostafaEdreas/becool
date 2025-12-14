<?php

use Illuminate\Support\Facades\Route;

Route::get('checkout','OrderController@index');
Route::get('orders/get-shipping-fees','OrderController@getShippingFees');
Route::post('orders/place-order','OrderController@placeOrder');


