<?php

use Illuminate\Support\Facades\Route;

Route::get('wishlists','WishlistController@index');
Route::get('wishlists/count','WishlistController@getCount');

Route::post('wishlists','WishlistController@store');
Route::delete('wishlists/{stock}','WishlistController@destroyItem');




