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
   Route::post('addcoursannalememoire','FileController@addcoursannalememoire');
   Route::get('ue1','UserController@ue1');
   Route::get('ue2','UserController@ue2');
   Route::get('ue3','UserController@ue3');
   Route::get('ue4','UserController@ue4');
   Route::get('ue5','UserController@ue5');
   Route::get('ue6','UserController@ue6');
   Route::get('ue7','UserController@ue7');
   Route::get('ue8','UserController@ue8');
   Route::get('ue9','UserController@ue9');
   Route::get('memoires','UserController@memoires');
   Route::post('addfile','FileController@addfile');
   Route::post('addmemoire','FileController@addmemoire');
   Route::post('addc1','FileController@addc1');
   Route::post('adda1','FileController@adda1');
   Route::post('addc2','FileController@addc2');
   Route::post('adda2','FileController@adda2');
   Route::post('addc3','FileController@addc3');
   Route::post('adda3','FileController@adda3');
   Route::post('addc4','FileController@addc4');
   Route::post('adda4','FileController@adda4');
   Route::post('addc5','FileController@addc5');
   Route::post('adda5','FileController@adda5');
   Route::post('addc6','FileController@addc6');
   Route::post('adda6','FileController@adda6');
   Route::post('addc7','FileController@addc7');
   Route::post('adda7','FileController@adda7');
   Route::post('addc8','FileController@addc8');
   Route::post('adda8','FileController@adda8');
   Route::post('addc9','FileController@addc9');
   Route::post('adda9','FileController@adda9');
   Route::post('downloadfiles','FileController@downloadfiles');
   Route::post('deletefiles','FileController@deletefiles');
   Route::get('utilisateurs','UserController@utilisateurs');
   Route::post('updateUserDatabase','UserController@updateUserDatabase');
   Route::post('signout','UserController@signout');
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
  Route::get('plandusite','UserController@plandusite');
  Route::get('mentionslegales','UserController@mentionslegales');
