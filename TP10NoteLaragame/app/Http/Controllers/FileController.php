<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Files;

class FileController extends Controller
{
  /**
  * Ajouter un fichier
  *
  * @param  \Illuminate\Http\Request  $request
  * @return \Illuminate\Http\Response
  */
  public function addfile( Request $request ){
    $name=$request->fichier->getClientOriginalName();
    $type='cours';
    $ue='ue1';
    $poster=session('name');

    if (!isset($name, $type, $ue, $poster)) {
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
    $filepath=$request->input('filepath');
    if(sizeof($filepath)==0){
      session(['message' => 'Veuillez cocher au moins une case.']);
      return redirect('admin/welcome');
    }

    $downloadpath="app/";
    $redirectpath="admin/";
    foreach($filepath as $file){
      return response()->download(storage_path($downloadpath.$file->type."/".$file->ue."/".$file->name));
    }

    //Telechargement du fichier


    session(['message' => 'Le fichier est téléchargé avec succès.']);
    return redirect('admin/welcome');
  }
}
