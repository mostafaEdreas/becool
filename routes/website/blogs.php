<?php

use Illuminate\Support\Facades\Route;

Route::get('blog/{link}','BlogController@show');
Route::get('blogs','BlogController@index');




