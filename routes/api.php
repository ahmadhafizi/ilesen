<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
 */

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
Route::any('payment/result/{id}', 'PaymentController@resultTest');

Route::any('pindaan/payment/result/{id}', 'AmendmentController@result');

Route::any('pembaharuan/payment/result/{id}', 'RenewController@result');
Route::any('permit/pembaharuan/payment/result/{id}', 'RenewPermitController@result');

Route::any('permit/processing/payment/result/{id}', 'PermitController@resultProcessing');
Route::any('permit/complete/payment/result/{id}', 'PermitController@resultComplete');

Route::any('payment/result314/{id}', 'PaymentController@result1');
// Route::any('payment/result312/{id}', 'PaymentController@result2');
