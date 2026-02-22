<?php

use Illuminate\Http\Request;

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

Route::middleware('auth:api')->get('/user', 'UserController@AuthRouteAPI');

// 

Route::prefix('mobile')->group(function () {

    Route::post('/login', 'Api\AuthController@login');



    Route::post('/class/insert', 'Api\ClassController@store');
    Route::put('/class/update/{id}', 'Api\ClassController@update');
    Route::delete('/class/delete/{id}', 'Api\ClassController@destroy');


    Route::middleware('auth.api')->group(function () {
        Route::get('/student', 'Api\StudentController@GETStudent');
        Route::post('/student/insert', 'Api\StudentController@store');


        
    });

});