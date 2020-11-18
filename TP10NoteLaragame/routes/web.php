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

/*Route::get('/', function () {
  return view('welcomeblade');
});*/
  Route::prefix('admin')->middleware('myuser.auth')->group( function(){

    Route::post('changepassword','UserController@changepassword');
    Route::get('deleteuser','UserController@deleteuser');
    Route::get('formpassword','UserController@formpassword');
    Route::get('welcome','UserController@welcome');
    Route::post('signout','UserController@signout');
    Route::post('changeage','UserController@changeage');
    Route::get('gamelist','VideoGameController@gamelist');
    Route::get('formgame','VideoGameController@formgame');
    Route::post('addgame','VideoGameController@addgame');
    Route::get('deletegame/{id}','VideoGameController@deletegame');
  });

  Route::post('adduser','UserController@adduser');
  Route::post('authenticate','UserController@authenticate');
  Route::get('/','UserController@home');
  Route::get('home','UserController@home');
  Route::get('infospratiques','UserController@infospratiques');
  Route::get('descriptiongrias','UserController@descriptiongrias');
  Route::get('accompagnementetudiants','UserController@accompagnementetudiants');
  Route::get('amenagementspedagogiques','UserController@amenagementspedagogiques');
  Route::get('unitesenseignements','UserController@unitesenseignements');
  Route::get('enseignants','UserController@enseignants');
  Route::get('contact','UserController@contact');
  Route::post('contactservice','UserController@contactservice');
  Route::get('signin','UserController@signin');
  Route::get('signup','UserController@signup');
