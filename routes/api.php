<?php

use App\Http\Controllers\UsersController;
use App\Http\Controllers\AddressesController;
use App\Http\Controllers\StreamAppsController;
use App\Http\Controllers\SubscriptionsController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('throttle:login')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    })->middleware('auth:sanctum');

    Route::post('login', [UsersController::class, 'login']);
    Route::post('logout', [UsersController::class, 'logout']);
});

Route::middleware('throttle:api')->group(function () {

    Route::get('get-users', [UsersController::class, 'getUsers']);
    Route::get('get-user/{id}', [UsersController::class, 'getUser']);
    Route::post('save-user', [UsersController::class, 'saveUser']);
    Route::put('user/edit/{id}', [UsersController::class, 'editUser']);
    Route::delete('user/delete', [UsersController::class, 'deleteUser']);

    Route::get('get-users-with-addresses-and-subscriptions', [UsersController::class, 'getUsersWithAddressesAndSubscriptions']);
    Route::get('get-user-with-addresses-and-subscriptions/{id}', [UsersController::class, 'getUserWithAddressesAndSubscriptions']);

    // Route::get('get-users-with-addresses', [AddressesController::class, 'getAddresses']);
    // Route::get('get-user-with-address/{id}', [AddressesController::class, 'getAddress']);
    // Route::post('save-user-address/{id}', [AddressesController::class, 'saveAddress']);
    // Route::put('address/edit/{id}', [AddressesController::class, 'editAddress']);
    // Route::delete('address/delete/{id}', [AddressesController::class, 'deleteAddress']);

    // Route::get('get-subscriptions', [SubscriptionsController::class, 'getSubscriptions']);
    // Route::get('get-subscription/{id}', [SubscriptionsController::class, 'getSubscription']);
    // Route::post('save-subscriptions', [SubscriptionsController::class, 'saveSubscription']);
    // Route::put('subscription/edit/{id}', [SubscriptionsController::class, 'editSubscription']);
    // Route::delete('subscription/delete/{id}', [SubscriptionsController::class, 'deleteSubscription']);

    Route::get('get-streamapps', [StreamAppsController::class, 'getStreamApps']);
    Route::get('get-streamapp/{id}', [StreamAppsController::class, 'getStreamApp']);
    Route::post('save-streamapp', [StreamAppsController::class, 'saveStreamApp']);
    Route::put('edit-streamapp/{id}', [StreamAppsController::class, 'editStreamApp']);
    Route::delete('delete-streamapp/{id}', [StreamAppsController::class, 'deleteStreamApp']);
});