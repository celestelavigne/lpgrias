<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Files;
use App\Videos;

class FileController extends Controller
{
  /**
  * Ajouter un fichier
  *
  * @param  \Illuminate\Http\Request  $request
  * @return \Illuminate\Http\Response
  */
  public function addfile( Request $request ){
    $name=null;
    if($request->hasFile('fichier')){
        $name=$request->fichier->getClientOriginalName();
    }


    $type=$request->input('type');
    $ue=$request->input('ues');
    $poster=session('name');
    $videoname=$request->input('videoname');
    $video=$request->input('video');

    if (!isset($type, $ue, $poster)) {
      session(['message' => 'Veuillez renseigner toutes les données.']);
      return redirect('admin/welcome');
    }

    if (!isset($video,$videoname)) {
      $video=null;
      $videoname=null;
    }
    else{
      $videos = new Videos;
      $videos->name = $videoname;
      $videos->link = $video;
      $videos->type = $type;
      $videos->ue = $ue;
      $videos->poster = $poster;

      try {
          // On crée le fichier dans la BDD
          $videos->save();
      }
      catch (\Illuminate\Database\QueryException $e) {
          return redirect('admin/welcome')->with('message','Ce nom de video est déjà utilisé.');
      }
    }

    if($name==null && $video==null){
      session(['message' => 'Veuillez renseigner toutes les données.']);
      return redirect('admin/welcome');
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
        return redirect('admin/welcome')->with('message','Ce nom de fichier est déjà utilisé.');
    }

    // Ajout du fichier sur Infomaniak
    $destination=$type.'/'.$ue.'/';

    $ok=$request->fichier->storeAs($destination, $request->fichier->getClientOriginalName());
    if(!$ok){
      session(['message' => 'Le fichier a rencontré des problèmes de téléchargements...']);
      return redirect('admin/welcome');
    }

    session(['message' => 'Le fichier / La vidéo a été téléchargé avec succès.']);
    return redirect('admin/welcome');
  }

  /**
  * Ajouter un mémoire
  *
  * @param  \Illuminate\Http\Request  $request
  * @return \Illuminate\Http\Response
  */
  public function addmemoire( Request $request ){
    //error_log("\n Enter the addMemoire Function");
    $name=null;
    if($request->hasFile('fichier')){
        $name=$request->fichier->getClientOriginalName();
        //error_log("\n addMemoire: File name: " . $name);
    }
    
    $type='memoires';
    $ue='memoires';
    $poster=session('name');

    if (!isset($name, $type, $ue, $poster)) {
      session(['message' => 'Veuillez renseigner toutes les données.']);
      //error_log("\n addMemoire: File name: " . $name . " cant get all data");
      return redirect('admin/welcome');
    } //else {
      //error_log("\n addMemoire: File name: " . $name . " all data were get");
    //}

    //On crée le fichier
    $file = new Files;
    $file->name = $name;
    $file->type = $type;
    $file->ue = $ue;
    $file->poster = $poster;
    //error_log("\n addMemoire: File name: " . $name . " file instance created");

    try {
        // On crée le fichier dans la BDD
        $file->save();
        //error_log("\n addMemoire: File name: " . $name . " was correctly uploaded in DB");
    }
    catch (\Illuminate\Database\QueryException $e) {
        //error_log("\n addMemoire: File name: " . $name . " cant be uploaded to DB: " . $e);
        return redirect('admin/welcome')->with('message','Ce nom de fichier est déjà utilisé.');
    }

    // Ajout du fichier sur Infomaniak
    $destination=$type.'/'.$ue.'/';

    
    //error_log("\n addMemoire: File name: " . $name . " is going to be uploaded on IK");
    $ok=$request->fichier->storeAs($destination, $request->fichier->getClientOriginalName());
    if(!$ok){
      //error_log("\n addMemoire: File name: " . $name . " is not uploaded on IK: " . $ok);
      session(['message' => 'Le fichier a rencontré des problèmes de téléchargements...']);
      return redirect('admin/welcome');
    }

    
    //error_log("\n addMemoire: File name: " . $name . " is uploaded on IK: " . $ok);
    session(['message' => 'Le fichier a été téléchargé avec succès.']);
    return redirect('admin/welcome');
  }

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
  * Supprime un ou plusieurs fichiers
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
}
