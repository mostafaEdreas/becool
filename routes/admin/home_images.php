<?php

use App\Http\Controllers\Admin\HomeImageController;
use Illuminate\Support\Facades\Route;

Route::resource('home-images', HomeImageController::class);

