<?php

use Illuminate\Support\Facades\Route;

Route::resource('/announcements', 'AnnouncementController')->except('show');