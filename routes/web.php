<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});


Route::get('/login', 'Auth\LoginController@showLoginForm')->name('login');
Route::post('/login', 'Auth\LoginController@login')->name('login');

// Middleware
Route::middleware('auth:admin')->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    
    Route::post('/logout', 'Auth\LoginController@logout')->name('logout');
    
    Route::resource('student', 'StudentController');
    Route::resource('class', 'ClassController');
    Route::get('/classGetMajor', 'Api\ClassController@index');
    // Route::get('/class/edit/{id}', 'Api\ClassController@index');

    Route::delete('stud-multidelete', 'StudentController@deleteAllSelected')->name('stud.multidelete');

    Route::prefix('mobile')->group(function () {

        
            // Route::post('/student/insert', 'Api\StudentController@store');

        

    });
});

// Route::post('/login', 'Auth\LoginController@authenticate');