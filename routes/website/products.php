<?php

use Illuminate\Support\Facades\Route;

Route::get('products','ProductController@index');
Route::get('products/search-suggests','ProductController@searchSuggests');

Route::get('products/best-seller','ProductController@bestSeller');
Route::get('products/offers','ProductController@offers');
Route::get('product/{link}','ProductController@show');
Route::post('products/review/{link}','ProductController@saveReview');



