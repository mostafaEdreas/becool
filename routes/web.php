<?php


use Illuminate\Support\Facades\Artisan;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\Route;

Route::fallback(function () {
    return response()->view('errors.404', [], 404);
})->middleware(['web']);

/////google Auth////
Route::get('login/google', 'Auth\LoginController@redirectToGoogleProvider');
Route::get('login/google/callback', 'Auth\LoginController@handleGoogleProviderCallback');


Route::get('paymob_txn_response_callback','PlaceOrderController@weAcceptCardPaymentCallback');
Route::get('paymob_txn2_response_callback','PlaceOrderController@weAcceptKioskCallback');

Route::group(['middleware'=>['web','localeSessionRedirect', 'localizationRedirect', 'localeViewPath'],'prefix' => LaravelLocalization::setLocale() ],function(){

    /////// site map///
    require base_path('routes/sitemap/sitemap.php');
});


Route::group(['middleware'=>['web','localeSessionRedirect', 'localizationRedirect', 'localeViewPath'],'prefix' => LaravelLocalization::setLocale() ],function(){
    Route::group(['middleware'=>['admin','web'],'prefix'=>'admin'],function(){

        ////////////////////////////////// reports/////////////////////////////
        Route::get('order-report', 'ReportController@orderReportView');
        Route::post('order-report', 'ReportController@orderReportResult');
        Route::get('daily-report', 'ReportController@dailyReportView');
        Route::post('daily-report', 'ReportController@dailyReportResult');
        Route::get('monthely-report', 'ReportController@monthelyReportView');
        Route::post('monthely-report', 'ReportController@monthelyReportResult');
        Route::get('weekly-report', 'ReportController@weeklyReportView');
        Route::post('weekly-report', 'ReportController@weeklyReportResult');
        Route::get('product-report', 'ReportController@productReportView');
        Route::post('product-report', 'ReportController@productReportResult');
        Route::get('orderProducts-report', 'ReportController@ordersProductsReportView');
        Route::post('orderProducts-report', 'ReportController@ordersProductsReportResult');
        Route::resource('winners', 'WinnerController');
        Route::resource('branches', 'BrancheController');
        Route::resource('installmentPartners', 'InstallmentPartnerController');

        Route::get('top_header','TopHeaderController@index');
        Route::PATCH('top_header','TopHeaderController@update');
    });
});


Route::group(['middleware'=>['web','localeSessionRedirect', 'localizationRedirect', 'localeViewPath'],'prefix' => LaravelLocalization::setLocale() ],function(){
    Route::get('thanks',function(){
        return view('website.thanks.index');
    });
    Auth::routes(['verify' => true]);
    // Route::get('{slug}/','WebsiteController@checkUrl')->name('checkUrl');
});


//////////// clearing cach and cache config///////
Route::get('/clear-cache', function() {
    $exitCode = Artisan::call('optimize:clear');
    return 'DONE'; //Return anything
});
