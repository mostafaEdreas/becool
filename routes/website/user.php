<?php

use App\Http\Controllers\Website\UserController;
use Illuminate\Support\Facades\Route;

Route::group(['middleware' => ['auth'], 'prefix' => 'dashboard'], function () {
    Route::get('my-account', [UserController::class, 'account']);
    Route::get('my-addresses', [UserController::class, 'addresses']);
    Route::patch('update-address/{address}', [UserController::class, 'updateAddress']);
    Route::post('add-address', [UserController::class, 'addAddress']);
    Route::delete('delete-address/{address}', [UserController::class, 'deleteAddress']);

    Route::get('my-orders', [UserController::class, 'orders']);
    Route::get('my-order-details/{order}', [UserController::class, 'orderDetails']);

    Route::get('edit-my-account', [UserController::class, 'editAccount']);
    Route::patch('update-my-account', [UserController::class, 'updateAccount']);
});
