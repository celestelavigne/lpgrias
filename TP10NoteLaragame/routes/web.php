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
   Route::post('changepseudo','UserController@changepseudo');
   Route::post('changepassword','UserController@changepassword');
   Route::post('deleteuser','UserController@deleteuser');
   Route::get('monprofil','UserController@monprofil');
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
   Route::post('downloadfiles','FileController@downloadfiles');
   Route::post('deletefile','FileController@deletefile');
   Route::post('deletefiles','FileController@deletefiles');
   Route::get('utilisateurs','UserController@utilisateurs');
   Route::get('profil/{username}', 'UserController@profil');
   Route::get('profil', 'UserController@profilonly');
   Route::post('profil/updateUserDatabase','UserController@updateUserDatabase');
   Route::post('profil/deleteanuser','UserController@deleteanuser');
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
