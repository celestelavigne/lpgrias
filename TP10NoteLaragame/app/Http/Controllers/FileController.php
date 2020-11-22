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
    // if (!$request->has(['name', 'password', 'passwordConfirm'])) {
    //   session(['message' => 'Veuillez remplir toutes les cases.']);
    //   return redirect('signup');
    // }

    $name=$request->fichier->getClientOriginalName();
    $type='cours';
    $ue='ue1';
    $poster=session('name');

    //On crée l'utilisateur
    $file = new Files;
    $file->name = $name;
    $file->type = $type;
    $file->ue = $ue;
    $file->poster = $poster;

    try {
        // On crée l'utilisateur dans la BDD
        $file->save();
    }
    catch (\Illuminate\Database\QueryException $e) {
        return redirect('admin/welcome')->with('message','Ce nom de fichier est déjà utilisé.');
    }

    $destination=$type.'/'.$ue.'/';
    // Ajout du fichier
    $ok=$request->fichier->storeAs($destination, $request->fichier->getClientOriginalName());
    if(!$ok){
      session(['message' => 'Le fichier a rencontré des problèmes de téléchargements...']);
      return redirect('admin/welcome');
    }
    
    session(['message' => 'Le fichier est téléchargé avec succès.']);
    return redirect('admin/welcome');

    //Telechargement du fichier
    /*$filename = $request->fichier->getClientOriginalName();

    return response()->download(storage_path('app/cours/' . $filename));

    session(['message' => 'Le fichier est téléchargé avec succès.']);
    return redirect('admin/welcome');*/
  }
}
