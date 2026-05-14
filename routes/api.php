<?php

use App\Http\Controllers\UsersController;
use App\Http\Controllers\AddressesController;
use App\Http\Controllers\streamAppsController;
use App\Http\Controllers\SubscriptionsController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('login', [UsersController::class, 'login']);

Route::get('get-users', [UsersController::class, 'getUsers']);
Route::get('get-user/{id}', [UsersController::class, 'getUser']);
Route::post('save-user', [UsersController::class, 'saveUser']);
Route::put('user/edit/{id}', [UsersController::class, 'editUser']);
Route::delete('user/delete/{id}', [UsersController::class, 'deleteUser']);
Route::get('get-users-with-addresses-and-subscriptions', [UsersController::class, 'getUsersWithAddressesAndSubscriptions']);

Route::get('get-users-with-addresses', [AddressesController::class, 'getAddresses']);
Route::get('get-user-with-address/{id}', [AddressesController::class, 'getAddress']);
Route::post('save-user-address/{id}', [AddressesController::class, 'saveAddress']);
Route::put('address/edit/{id}', [AddressesController::class, 'editAddress']);
Route::delete('address/delete/{id}', [AddressesController::class, 'deleteAddress']);

Route::get('get-subscriptions', [SubscriptionsController::class, 'getSubscriptions']);
Route::get('get-subscription/{id}', [SubscriptionsController::class, 'getSubscription']);
Route::post('save-subscriptions', [SubscriptionsController::class, 'saveSubscription']);
Route::put('subscription/edit/{id}', [SubscriptionsController::class, 'editSubscription']);
Route::delete('subscription/delete/{id}', [SubscriptionsController::class, 'deleteSubscription']);

Route::get('get-streamapps', [streamAppsController::class, 'getStreamApps']);
Route::get('get-streamapp/{id}', [streamAppsController::class, 'getStreamApp']);
Route::post('save-streamapp', [streamAppsController::class, 'saveStreamApp']);
Route::put('edit-streamapp/{id}', [streamAppsController::class, 'editStreamApp']);
Route::delete('delete-streamapp/{id}', [streamAppsController::class, 'deleteStreamApp']);