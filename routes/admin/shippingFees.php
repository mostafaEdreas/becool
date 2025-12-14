<?php

use Illuminate\Support\Facades\Route;

  Route::get('shipping/fees','ShippingFeesController@index')->name('admin.shipping.fees.index');
  Route::PATCH('shipping/fees/update','ShippingFeesController@update')->name('admin.shipping.fees.update');
  Route::get('shipping/fees/add-new-area','ShippingFeesController@addNewArea')->name('admin.shipping.fees.addNewArea');