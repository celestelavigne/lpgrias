<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Files;
use App\Videos;

class FileController extends Controller
{
  /**
  * Télécharger un fichier
  *
  * @param  \Illuminate\Http\Request  $request
  * @return \Illuminate\Http\Response
  */
  public function downloadfiles( Request $request ){
    if(!$request->has('filepath')){
      session(['message' => 'Aucun fichier téléchargeable.']);
      return redirect('admin/welcome');
    }

    $filepath=$request->input('filepath');

    //Telechargement du fichier
    try{
      session(['message' => 'Fichier téléchargé avec succès!']);
      return response()->download(storage_path("app/public/".$filepath));
    }
    catch(Exception $e){
      session(['message' => 'Aucun fichier téléchargeable : '.$e]);
      return redirect('admin/welcome');
    }
  }

  /**
  * Supprimer un ou plusieurs fichiers
  *
  * @param  \Illuminate\Http\Request  $request
  * @return \Illuminate\Http\Response
  */
  public function deletefiles( Request $request ){
    $fichiers=$request->input('fichiers');
    $videosfiles=$request->input('videosfiles');
    if((empty($fichiers)) && (empty($videosfiles))){
      session(['message' => 'Aucun fichier / vidéo à supprimer.']);
      return redirect('admin/welcome');
    }

    if(!empty($fichiers)){
      foreach($fichiers as $fichier){
        //Suppression de la BDD
        try{
          $file=Files::where('id',$fichier)->first();
        }
        catch (\Illuminate\Database\QueryException $e) {
            return redirect('admin/welcome')->with('message',"Erreur : Le fichier à supprimer n'existe déjà plus dans la base de données.");
        }

        //Suppression de l'espace de stockage
        $filepath=$file->type."/".$file->ue."/".$file->name;
        try{
          Storage::delete($filepath);
        }
        catch (Exception $e) {
            return redirect('signup')->with('message',"Erreur : Le fichier à supprimer n'existe déjà plus sur l'espace de stockage.");
        }

        //Suppression de la BDD
        try{
          $file=Files::destroy('id',$fichier);
        }
        catch (\Illuminate\Database\QueryException $e) {
            return redirect('admin/welcome')->with('message',"Erreur : Le fichier à supprimer n'existe déjà plus dans la base de données.");
        }
      }
    }

    if(!empty($videosfiles)){
      foreach($videosfiles as $videosfile){
        //Suppression de la BDD
        try{
          $video=Videos::destroy('id',$videosfile);
        }
        catch (\Illuminate\Database\QueryException $e) {
            return redirect('admin/welcome')->with('message',"Erreur : La vidéo à supprimer n'existe déjà plus dans la base de données.");
        }
      }
    }

    session(['message' => 'Fichier(s) supprimé(s) / vidéo(s) avec succès!']);
    return redirect('admin/welcome');
  }











  /* - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - 
   *
   * 
   * 
   * AJOUT DE FICHIERS
   * 
   * 
   * 
   * - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - */


  /**
  * Ajouter un mémoire
  *
  * @param  \Illuminate\Http\Request  $request
  * @return \Illuminate\Http\Response
  */
  public function addmemoire( Request $request ){
    $name=null;
    if($request->hasFile('fichier')){
        $name=$request->fichier->getClientOriginalName();
    }
    $poster=session('name');

    if (!isset($name, $poster)) {
      session(['message' => 'Veuillez renseigner toutes les données.']);
      return redirect('admin/memoires');
    }

    
    $type='memoires';
    $ue='memoires';
    //On crée le fichier
    $file = new Files;
    $file->name = $name;
    $file->type = $type;
    $file->ue = $ue;
    $file->poster = $poster;

    try {
        // On crée le fichier dans la BDD
        $file->save();
    }
    catch (\Illuminate\Database\QueryException $e) {
        return redirect('admin/memoires')->with('message','Ce nom de fichier est déjà utilisé.');
    }

    // Ajout du fichier sur Infomaniak
    $destination=$type.'/'.$ue.'/';

    
    $ok=$request->fichier->storeAs($destination, $request->fichier->getClientOriginalName());
    if(!$ok){
      session(['message' => 'Le fichier a rencontré des problèmes de téléchargements...']);
      return redirect('admin/memoires');
    }

    session(['message' => 'Le fichier a été téléchargé avec succès.']);
    return redirect('admin/memoires');
  }

    /**
  * Ajouter un cours, un annale ou un mémoire
  *
  * @param  \Illuminate\Http\Request  $request
  * @return \Illuminate\Http\Response
  */
  public function addcoursannalememoire( Request $request ){
    if (!$request->has(['type', 'ue'])) {
      session(['message' => 'Les données type et ue sont manquantes !']);
      return redirect('admin/welcome');
    }
    $type=$request->input('type');
    $ue=$request->input('ue');
    $name=null;
    if($request->hasFile('fichier')){
        $name=$request->fichier->getClientOriginalName();
    }
    $poster=session('name');

    if (!isset($name, $poster)) {
      session(['message' => 'Veuillez renseigner toutes les données.']);
      return redirect('admin/'.$ue);
    }

    //On crée le fichier
    $file = new Files;
    $file->name = $name;
    $file->type = $type;
    $file->ue = $ue;
    $file->poster = $poster;

    try {
        // On crée le fichier dans la BDD
        $file->save();
    }
    catch (\Illuminate\Database\QueryException $e) {
        return redirect('admin/'.$ue)->with('message','Ce nom de fichier est déjà utilisé.');
    }

    // Ajout du fichier sur Infomaniak
    $destination=$type.'/'.$ue.'/';

    
    $ok=$request->fichier->storeAs($destination, $request->fichier->getClientOriginalName());
    if(!$ok){
      session(['message' => 'Le fichier a rencontré des problèmes de téléchargements...']);
      return redirect('admin/'.$ue);
    }

    session(['message' => 'Le fichier a été téléchargé avec succès.']);
    return redirect('admin/'.$ue);
  }

  /**
  * Ajouter un cours dans l'ue1
  *
  * @param  \Illuminate\Http\Request  $request
  * @return \Illuminate\Http\Response
  */
  public function addc1( Request $request ){
    $type='cours';
    $ue='ue1';
    $name=null;
    if($request->hasFile('fichier')){
        $name=$request->fichier->getClientOriginalName();
    }
    $poster=session('name');

    if (!isset($name, $poster)) {
      session(['message' => 'Veuillez renseigner toutes les données.']);
      return redirect('admin/'.$ue);
    }

    //On crée le fichier
    $file = new Files;
    $file->name = $name;
    $file->type = $type;
    $file->ue = $ue;
    $file->poster = $poster;

    try {
        // On crée le fichier dans la BDD
        $file->save();
    }
    catch (\Illuminate\Database\QueryException $e) {
        return redirect('admin/'.$ue)->with('message','Ce nom de fichier est déjà utilisé.');
    }

    // Ajout du fichier sur Infomaniak
    $destination=$type.'/'.$ue.'/';

    
    $ok=$request->fichier->storeAs($destination, $request->fichier->getClientOriginalName());
    if(!$ok){
      session(['message' => 'Le fichier a rencontré des problèmes de téléchargements...']);
      return redirect('admin/'.$ue);
    }

    session(['message' => 'Le fichier a été téléchargé avec succès.']);
    return redirect('admin/'.$ue);
  }

  /**
  * Ajouter un annale dans l'ue1
  *
  * @param  \Illuminate\Http\Request  $request
  * @return \Illuminate\Http\Response
  */
  public function adda1( Request $request ){
    $type='annales';
    $ue='ue1';
    $name=null;
    if($request->hasFile('fichier')){
        $name=$request->fichier->getClientOriginalName();
    }
    $poster=session('name');

    if (!isset($name, $poster)) {
      session(['message' => 'Veuillez renseigner toutes les données.']);
      return redirect('admin/'.$ue);
    }

    //On crée le fichier
    $file = new Files;
    $file->name = $name;
    $file->type = $type;
    $file->ue = $ue;
    $file->poster = $poster;

    try {
        // On crée le fichier dans la BDD
        $file->save();
    }
    catch (\Illuminate\Database\QueryException $e) {
        return redirect('admin/'.$ue)->with('message','Ce nom de fichier est déjà utilisé.');
    }

    // Ajout du fichier sur Infomaniak
    $destination=$type.'/'.$ue.'/';

    
    $ok=$request->fichier->storeAs($destination, $request->fichier->getClientOriginalName());
    if(!$ok){
      session(['message' => 'Le fichier a rencontré des problèmes de téléchargements...']);
      return redirect('admin/'.$ue);
    }

    session(['message' => 'Le fichier a été téléchargé avec succès.']);
    return redirect('admin/'.$ue);
  }

  /**
  * Ajouter un cours dans l'ue2
  *
  * @param  \Illuminate\Http\Request  $request
  * @return \Illuminate\Http\Response
  */
  public function addc2( Request $request ){
    $type='cours';
    $ue='ue2';
    $name=null;
    if($request->hasFile('fichier')){
        $name=$request->fichier->getClientOriginalName();
    }
    $poster=session('name');

    if (!isset($name, $poster)) {
      session(['message' => 'Veuillez renseigner toutes les données.']);
      return redirect('admin/'.$ue);
    }

    //On crée le fichier
    $file = new Files;
    $file->name = $name;
    $file->type = $type;
    $file->ue = $ue;
    $file->poster = $poster;

    try {
        // On crée le fichier dans la BDD
        $file->save();
    }
    catch (\Illuminate\Database\QueryException $e) {
        return redirect('admin/'.$ue)->with('message','Ce nom de fichier est déjà utilisé.');
    }

    // Ajout du fichier sur Infomaniak
    $destination=$type.'/'.$ue.'/';

    
    $ok=$request->fichier->storeAs($destination, $request->fichier->getClientOriginalName());
    if(!$ok){
      session(['message' => 'Le fichier a rencontré des problèmes de téléchargements...']);
      return redirect('admin/'.$ue);
    }

    session(['message' => 'Le fichier a été téléchargé avec succès.']);
    return redirect('admin/'.$ue);
  }

  /**
  * Ajouter un annale dans l'ue2
  *
  * @param  \Illuminate\Http\Request  $request
  * @return \Illuminate\Http\Response
  */
  public function adda2( Request $request ){
    $type='annales';
    $ue='ue2';
    $name=null;
    if($request->hasFile('fichier')){
        $name=$request->fichier->getClientOriginalName();
    }
    $poster=session('name');

    if (!isset($name, $poster)) {
      session(['message' => 'Veuillez renseigner toutes les données.']);
      return redirect('admin/'.$ue);
    }

    //On crée le fichier
    $file = new Files;
    $file->name = $name;
    $file->type = $type;
    $file->ue = $ue;
    $file->poster = $poster;

    try {
        // On crée le fichier dans la BDD
        $file->save();
    }
    catch (\Illuminate\Database\QueryException $e) {
        return redirect('admin/'.$ue)->with('message','Ce nom de fichier est déjà utilisé.');
    }

    // Ajout du fichier sur Infomaniak
    $destination=$type.'/'.$ue.'/';

    
    $ok=$request->fichier->storeAs($destination, $request->fichier->getClientOriginalName());
    if(!$ok){
      session(['message' => 'Le fichier a rencontré des problèmes de téléchargements...']);
      return redirect('admin/'.$ue);
    }

    session(['message' => 'Le fichier a été téléchargé avec succès.']);
    return redirect('admin/'.$ue);
  }

  /**
  * Ajouter un cours dans l'ue3
  *
  * @param  \Illuminate\Http\Request  $request
  * @return \Illuminate\Http\Response
  */
  public function addc3( Request $request ){
    $type='cours';
    $ue='ue3';
    $name=null;
    if($request->hasFile('fichier')){
        $name=$request->fichier->getClientOriginalName();
    }
    $poster=session('name');

    if (!isset($name, $poster)) {
      session(['message' => 'Veuillez renseigner toutes les données.']);
      return redirect('admin/'.$ue);
    }

    //On crée le fichier
    $file = new Files;
    $file->name = $name;
    $file->type = $type;
    $file->ue = $ue;
    $file->poster = $poster;

    try {
        // On crée le fichier dans la BDD
        $file->save();
    }
    catch (\Illuminate\Database\QueryException $e) {
        return redirect('admin/'.$ue)->with('message','Ce nom de fichier est déjà utilisé.');
    }

    // Ajout du fichier sur Infomaniak
    $destination=$type.'/'.$ue.'/';

    
    $ok=$request->fichier->storeAs($destination, $request->fichier->getClientOriginalName());
    if(!$ok){
      session(['message' => 'Le fichier a rencontré des problèmes de téléchargements...']);
      return redirect('admin/'.$ue);
    }

    session(['message' => 'Le fichier a été téléchargé avec succès.']);
    return redirect('admin/'.$ue);
  }

  /**
  * Ajouter un annale dans l'ue3
  *
  * @param  \Illuminate\Http\Request  $request
  * @return \Illuminate\Http\Response
  */
  public function adda3( Request $request ){
    $type='annales';
    $ue='ue3';
    $name=null;
    if($request->hasFile('fichier')){
        $name=$request->fichier->getClientOriginalName();
    }
    $poster=session('name');

    if (!isset($name, $poster)) {
      session(['message' => 'Veuillez renseigner toutes les données.']);
      return redirect('admin/'.$ue);
    }

    //On crée le fichier
    $file = new Files;
    $file->name = $name;
    $file->type = $type;
    $file->ue = $ue;
    $file->poster = $poster;

    try {
        // On crée le fichier dans la BDD
        $file->save();
    }
    catch (\Illuminate\Database\QueryException $e) {
        return redirect('admin/'.$ue)->with('message','Ce nom de fichier est déjà utilisé.');
    }

    // Ajout du fichier sur Infomaniak
    $destination=$type.'/'.$ue.'/';

    
    $ok=$request->fichier->storeAs($destination, $request->fichier->getClientOriginalName());
    if(!$ok){
      session(['message' => 'Le fichier a rencontré des problèmes de téléchargements...']);
      return redirect('admin/'.$ue);
    }

    session(['message' => 'Le fichier a été téléchargé avec succès.']);
    return redirect('admin/'.$ue);
  }

  /**
  * Ajouter un cours dans l'ue4
  *
  * @param  \Illuminate\Http\Request  $request
  * @return \Illuminate\Http\Response
  */
  public function addc4( Request $request ){
    $type='cours';
    $ue='ue4';
    $name=null;
    if($request->hasFile('fichier')){
        $name=$request->fichier->getClientOriginalName();
    }
    $poster=session('name');

    if (!isset($name, $poster)) {
      session(['message' => 'Veuillez renseigner toutes les données.']);
      return redirect('admin/'.$ue);
    }

    //On crée le fichier
    $file = new Files;
    $file->name = $name;
    $file->type = $type;
    $file->ue = $ue;
    $file->poster = $poster;

    try {
        // On crée le fichier dans la BDD
        $file->save();
    }
    catch (\Illuminate\Database\QueryException $e) {
        return redirect('admin/'.$ue)->with('message','Ce nom de fichier est déjà utilisé.');
    }

    // Ajout du fichier sur Infomaniak
    $destination=$type.'/'.$ue.'/';

    
    $ok=$request->fichier->storeAs($destination, $request->fichier->getClientOriginalName());
    if(!$ok){
      session(['message' => 'Le fichier a rencontré des problèmes de téléchargements...']);
      return redirect('admin/'.$ue);
    }

    session(['message' => 'Le fichier a été téléchargé avec succès.']);
    return redirect('admin/'.$ue);
  }

  /**
  * Ajouter un annale dans l'ue4
  *
  * @param  \Illuminate\Http\Request  $request
  * @return \Illuminate\Http\Response
  */
  public function adda4( Request $request ){
    $type='annales';
    $ue='ue4';
    $name=null;
    if($request->hasFile('fichier')){
        $name=$request->fichier->getClientOriginalName();
    }
    $poster=session('name');

    if (!isset($name, $poster)) {
      session(['message' => 'Veuillez renseigner toutes les données.']);
      return redirect('admin/'.$ue);
    }

    //On crée le fichier
    $file = new Files;
    $file->name = $name;
    $file->type = $type;
    $file->ue = $ue;
    $file->poster = $poster;

    try {
        // On crée le fichier dans la BDD
        $file->save();
    }
    catch (\Illuminate\Database\QueryException $e) {
        return redirect('admin/'.$ue)->with('message','Ce nom de fichier est déjà utilisé.');
    }

    // Ajout du fichier sur Infomaniak
    $destination=$type.'/'.$ue.'/';

    
    $ok=$request->fichier->storeAs($destination, $request->fichier->getClientOriginalName());
    if(!$ok){
      session(['message' => 'Le fichier a rencontré des problèmes de téléchargements...']);
      return redirect('admin/'.$ue);
    }

    session(['message' => 'Le fichier a été téléchargé avec succès.']);
    return redirect('admin/'.$ue);
  }

  /**
  * Ajouter un cours dans l'ue5
  *
  * @param  \Illuminate\Http\Request  $request
  * @return \Illuminate\Http\Response
  */
  public function addc5( Request $request ){
    $type='cours';
    $ue='ue5';
    $name=null;
    if($request->hasFile('fichier')){
        $name=$request->fichier->getClientOriginalName();
    }
    $poster=session('name');

    if (!isset($name, $poster)) {
      session(['message' => 'Veuillez renseigner toutes les données.']);
      return redirect('admin/'.$ue);
    }

    //On crée le fichier
    $file = new Files;
    $file->name = $name;
    $file->type = $type;
    $file->ue = $ue;
    $file->poster = $poster;

    try {
        // On crée le fichier dans la BDD
        $file->save();
    }
    catch (\Illuminate\Database\QueryException $e) {
        return redirect('admin/'.$ue)->with('message','Ce nom de fichier est déjà utilisé.');
    }

    // Ajout du fichier sur Infomaniak
    $destination=$type.'/'.$ue.'/';

    
    $ok=$request->fichier->storeAs($destination, $request->fichier->getClientOriginalName());
    if(!$ok){
      session(['message' => 'Le fichier a rencontré des problèmes de téléchargements...']);
      return redirect('admin/'.$ue);
    }

    session(['message' => 'Le fichier a été téléchargé avec succès.']);
    return redirect('admin/'.$ue);
  }

  /**
  * Ajouter un annale dans l'ue5
  *
  * @param  \Illuminate\Http\Request  $request
  * @return \Illuminate\Http\Response
  */
  public function adda5( Request $request ){
    $type='annales';
    $ue='ue5';
    $name=null;
    if($request->hasFile('fichier')){
        $name=$request->fichier->getClientOriginalName();
    }
    $poster=session('name');

    if (!isset($name, $poster)) {
      session(['message' => 'Veuillez renseigner toutes les données.']);
      return redirect('admin/'.$ue);
    }

    //On crée le fichier
    $file = new Files;
    $file->name = $name;
    $file->type = $type;
    $file->ue = $ue;
    $file->poster = $poster;

    try {
        // On crée le fichier dans la BDD
        $file->save();
    }
    catch (\Illuminate\Database\QueryException $e) {
        return redirect('admin/'.$ue)->with('message','Ce nom de fichier est déjà utilisé.');
    }

    // Ajout du fichier sur Infomaniak
    $destination=$type.'/'.$ue.'/';

    
    $ok=$request->fichier->storeAs($destination, $request->fichier->getClientOriginalName());
    if(!$ok){
      session(['message' => 'Le fichier a rencontré des problèmes de téléchargements...']);
      return redirect('admin/'.$ue);
    }

    session(['message' => 'Le fichier a été téléchargé avec succès.']);
    return redirect('admin/'.$ue);
  }

  /**
  * Ajouter un cours dans l'ue6
  *
  * @param  \Illuminate\Http\Request  $request
  * @return \Illuminate\Http\Response
  */
  public function addc6( Request $request ){
    $type='cours';
    $ue='ue6';
    $name=null;
    if($request->hasFile('fichier')){
        $name=$request->fichier->getClientOriginalName();
    }
    $poster=session('name');

    if (!isset($name, $poster)) {
      session(['message' => 'Veuillez renseigner toutes les données.']);
      return redirect('admin/'.$ue);
    }

    //On crée le fichier
    $file = new Files;
    $file->name = $name;
    $file->type = $type;
    $file->ue = $ue;
    $file->poster = $poster;

    try {
        // On crée le fichier dans la BDD
        $file->save();
    }
    catch (\Illuminate\Database\QueryException $e) {
        return redirect('admin/'.$ue)->with('message','Ce nom de fichier est déjà utilisé.');
    }

    // Ajout du fichier sur Infomaniak
    $destination=$type.'/'.$ue.'/';

    
    $ok=$request->fichier->storeAs($destination, $request->fichier->getClientOriginalName());
    if(!$ok){
      session(['message' => 'Le fichier a rencontré des problèmes de téléchargements...']);
      return redirect('admin/'.$ue);
    }

    session(['message' => 'Le fichier a été téléchargé avec succès.']);
    return redirect('admin/'.$ue);
  }

  /**
  * Ajouter un annale dans l'ue6
  *
  * @param  \Illuminate\Http\Request  $request
  * @return \Illuminate\Http\Response
  */
  public function adda6( Request $request ){
    $type='annales';
    $ue='ue6';
    $name=null;
    if($request->hasFile('fichier')){
        $name=$request->fichier->getClientOriginalName();
    }
    $poster=session('name');

    if (!isset($name, $poster)) {
      session(['message' => 'Veuillez renseigner toutes les données.']);
      return redirect('admin/'.$ue);
    }

    //On crée le fichier
    $file = new Files;
    $file->name = $name;
    $file->type = $type;
    $file->ue = $ue;
    $file->poster = $poster;

    try {
        // On crée le fichier dans la BDD
        $file->save();
    }
    catch (\Illuminate\Database\QueryException $e) {
        return redirect('admin/'.$ue)->with('message','Ce nom de fichier est déjà utilisé.');
    }

    // Ajout du fichier sur Infomaniak
    $destination=$type.'/'.$ue.'/';

    
    $ok=$request->fichier->storeAs($destination, $request->fichier->getClientOriginalName());
    if(!$ok){
      session(['message' => 'Le fichier a rencontré des problèmes de téléchargements...']);
      return redirect('admin/'.$ue);
    }

    session(['message' => 'Le fichier a été téléchargé avec succès.']);
    return redirect('admin/'.$ue);
  }

  /**
  * Ajouter un cours dans l'ue7
  *
  * @param  \Illuminate\Http\Request  $request
  * @return \Illuminate\Http\Response
  */
  public function addc7( Request $request ){
    $type='cours';
    $ue='ue7';
    $name=null;
    if($request->hasFile('fichier')){
        $name=$request->fichier->getClientOriginalName();
    }
    $poster=session('name');

    if (!isset($name, $poster)) {
      session(['message' => 'Veuillez renseigner toutes les données.']);
      return redirect('admin/'.$ue);
    }

    //On crée le fichier
    $file = new Files;
    $file->name = $name;
    $file->type = $type;
    $file->ue = $ue;
    $file->poster = $poster;

    try {
        // On crée le fichier dans la BDD
        $file->save();
    }
    catch (\Illuminate\Database\QueryException $e) {
        return redirect('admin/'.$ue)->with('message','Ce nom de fichier est déjà utilisé.');
    }

    // Ajout du fichier sur Infomaniak
    $destination=$type.'/'.$ue.'/';

    
    $ok=$request->fichier->storeAs($destination, $request->fichier->getClientOriginalName());
    if(!$ok){
      session(['message' => 'Le fichier a rencontré des problèmes de téléchargements...']);
      return redirect('admin/'.$ue);
    }

    session(['message' => 'Le fichier a été téléchargé avec succès.']);
    return redirect('admin/'.$ue);
  }

  /**
  * Ajouter un annale dans l'ue7
  *
  * @param  \Illuminate\Http\Request  $request
  * @return \Illuminate\Http\Response
  */
  public function adda7( Request $request ){
    $type='annales';
    $ue='ue7';
    $name=null;
    if($request->hasFile('fichier')){
        $name=$request->fichier->getClientOriginalName();
    }
    $poster=session('name');

    if (!isset($name, $poster)) {
      session(['message' => 'Veuillez renseigner toutes les données.']);
      return redirect('admin/'.$ue);
    }

    //On crée le fichier
    $file = new Files;
    $file->name = $name;
    $file->type = $type;
    $file->ue = $ue;
    $file->poster = $poster;

    try {
        // On crée le fichier dans la BDD
        $file->save();
    }
    catch (\Illuminate\Database\QueryException $e) {
        return redirect('admin/'.$ue)->with('message','Ce nom de fichier est déjà utilisé.');
    }

    // Ajout du fichier sur Infomaniak
    $destination=$type.'/'.$ue.'/';

    
    $ok=$request->fichier->storeAs($destination, $request->fichier->getClientOriginalName());
    if(!$ok){
      session(['message' => 'Le fichier a rencontré des problèmes de téléchargements...']);
      return redirect('admin/'.$ue);
    }

    session(['message' => 'Le fichier a été téléchargé avec succès.']);
    return redirect('admin/'.$ue);
  }

  /**
  * Ajouter un cours dans l'ue8
  *
  * @param  \Illuminate\Http\Request  $request
  * @return \Illuminate\Http\Response
  */
  public function addc8( Request $request ){
    $type='cours';
    $ue='ue8';
    $name=null;
    if($request->hasFile('fichier')){
        $name=$request->fichier->getClientOriginalName();
    }
    $poster=session('name');

    if (!isset($name, $poster)) {
      session(['message' => 'Veuillez renseigner toutes les données.']);
      return redirect('admin/'.$ue);
    }

    //On crée le fichier
    $file = new Files;
    $file->name = $name;
    $file->type = $type;
    $file->ue = $ue;
    $file->poster = $poster;

    try {
        // On crée le fichier dans la BDD
        $file->save();
    }
    catch (\Illuminate\Database\QueryException $e) {
        return redirect('admin/'.$ue)->with('message','Ce nom de fichier est déjà utilisé.');
    }

    // Ajout du fichier sur Infomaniak
    $destination=$type.'/'.$ue.'/';

    
    $ok=$request->fichier->storeAs($destination, $request->fichier->getClientOriginalName());
    if(!$ok){
      session(['message' => 'Le fichier a rencontré des problèmes de téléchargements...']);
      return redirect('admin/'.$ue);
    }

    session(['message' => 'Le fichier a été téléchargé avec succès.']);
    return redirect('admin/'.$ue);
  }

  /**
  * Ajouter un annale dans l'ue8
  *
  * @param  \Illuminate\Http\Request  $request
  * @return \Illuminate\Http\Response
  */
  public function adda8( Request $request ){
    $type='annales';
    $ue='ue8';
    $name=null;
    if($request->hasFile('fichier')){
        $name=$request->fichier->getClientOriginalName();
    }
    $poster=session('name');

    if (!isset($name, $poster)) {
      session(['message' => 'Veuillez renseigner toutes les données.']);
      return redirect('admin/'.$ue);
    }

    //On crée le fichier
    $file = new Files;
    $file->name = $name;
    $file->type = $type;
    $file->ue = $ue;
    $file->poster = $poster;

    try {
        // On crée le fichier dans la BDD
        $file->save();
    }
    catch (\Illuminate\Database\QueryException $e) {
        return redirect('admin/'.$ue)->with('message','Ce nom de fichier est déjà utilisé.');
    }

    // Ajout du fichier sur Infomaniak
    $destination=$type.'/'.$ue.'/';

    
    $ok=$request->fichier->storeAs($destination, $request->fichier->getClientOriginalName());
    if(!$ok){
      session(['message' => 'Le fichier a rencontré des problèmes de téléchargements...']);
      return redirect('admin/'.$ue);
    }

    session(['message' => 'Le fichier a été téléchargé avec succès.']);
    return redirect('admin/'.$ue);
  }

  /**
  * Ajouter un cours dans l'ue9
  *
  * @param  \Illuminate\Http\Request  $request
  * @return \Illuminate\Http\Response
  */
  public function addc9( Request $request ){
    $type='cours';
    $ue='ue9';
    $name=null;
    if($request->hasFile('fichier')){
        $name=$request->fichier->getClientOriginalName();
    }
    $poster=session('name');

    if (!isset($name, $poster)) {
      session(['message' => 'Veuillez renseigner toutes les données.']);
      return redirect('admin/'.$ue);
    }

    //On crée le fichier
    $file = new Files;
    $file->name = $name;
    $file->type = $type;
    $file->ue = $ue;
    $file->poster = $poster;

    try {
        // On crée le fichier dans la BDD
        $file->save();
    }
    catch (\Illuminate\Database\QueryException $e) {
        return redirect('admin/'.$ue)->with('message','Ce nom de fichier est déjà utilisé.');
    }

    // Ajout du fichier sur Infomaniak
    $destination=$type.'/'.$ue.'/';

    
    $ok=$request->fichier->storeAs($destination, $request->fichier->getClientOriginalName());
    if(!$ok){
      session(['message' => 'Le fichier a rencontré des problèmes de téléchargements...']);
      return redirect('admin/'.$ue);
    }

    session(['message' => 'Le fichier a été téléchargé avec succès.']);
    return redirect('admin/'.$ue);
  }

  /**
  * Ajouter un annale dans l'ue9
  *
  * @param  \Illuminate\Http\Request  $request
  * @return \Illuminate\Http\Response
  */
  public function adda9( Request $request ){
    $type='annales';
    $ue='ue9';
    $name=null;
    if($request->hasFile('fichier')){
        $name=$request->fichier->getClientOriginalName();
    }
    $poster=session('name');

    if (!isset($name, $poster)) {
      session(['message' => 'Veuillez renseigner toutes les données.']);
      return redirect('admin/'.$ue);
    }

    //On crée le fichier
    $file = new Files;
    $file->name = $name;
    $file->type = $type;
    $file->ue = $ue;
    $file->poster = $poster;

    try {
        // On crée le fichier dans la BDD
        $file->save();
    }
    catch (\Illuminate\Database\QueryException $e) {
        return redirect('admin/'.$ue)->with('message','Ce nom de fichier est déjà utilisé.');
    }

    // Ajout du fichier sur Infomaniak
    $destination=$type.'/'.$ue.'/';

    
    $ok=$request->fichier->storeAs($destination, $request->fichier->getClientOriginalName());
    if(!$ok){
      session(['message' => 'Le fichier a rencontré des problèmes de téléchargements...']);
      return redirect('admin/'.$ue);
    }

    session(['message' => 'Le fichier a été téléchargé avec succès.']);
    return redirect('admin/'.$ue);
  }
}
