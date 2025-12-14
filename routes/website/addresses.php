<?php

use Illuminate\Support\Facades\Route;

Route::get('addresses/get-areas','AddressController@getAreas');
Route::get('addresses/get-regions','AddressController@getRegions');
