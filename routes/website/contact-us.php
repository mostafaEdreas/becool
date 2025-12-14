<?php

use Illuminate\Support\Facades\Route;

Route::get('contact-us','ContactUsController@index');
Route::post('save/contact-us','ContactUsController@saveContactUs');
Route::get('contact-us/thanks',function(){
    return view('website.contact.thanks');
});