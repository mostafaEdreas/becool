<?php

use Illuminate\Support\Facades\Route;

Route::resource('/blogs', 'BlogController')->except('show');
