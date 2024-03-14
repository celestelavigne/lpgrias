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
      return;
    }

    $filepath=$request->input('filepath');

    //Telechargement du fichier
    try{
      session(['message' => 'Fichier téléchargé avec succès!']);
      return response()->download(storage_path("app/public/".$filepath));
    }
    catch(Exception $e){
      session(['message' => 'Aucun fichier téléchargeable : '.$e]);
      return;
    }
  }



  /**
  * Supprimer un fichier
  *
  * @param  \Illuminate\Http\Request  $request
  * @return \Illuminate\Http\Response
  */
  public function deletefile( Request $request ){
    if(!$request->has('filepath')){
      session(['message' => 'Aucun fichier à supprimer.']);
      return;
    }

    $filepath=$request->input('filepath');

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
}
