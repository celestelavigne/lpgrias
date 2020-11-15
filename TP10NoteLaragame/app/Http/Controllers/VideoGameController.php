<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\VideoGames;

class VideoGameController extends Controller
{
  /**
  * Show the gamelist page
  *
  * @param  \Illuminate\Http\Request  $request
  * @return \Illuminate\Http\Response
  */
  public function gamelist( Request $request ){
    $all = VideoGames::where('proprietaire',$request->session()->get('name'))->get();
    return view('gamelist')->with('games', $all);
  }

  /**
  * Show the formgame page
  *
  * @param  \Illuminate\Http\Request  $request
  * @return \Illuminate\Http\Response
  */
  public function formgame( Request $request ){
    return view('formgame')->with('name', session('name'));
  }

  /**
 * Add a new game
 *
 * @param  \Illuminate\Http\Request  $request
 * @return \Illuminate\Http\Response
 */
 public function addgame( Request $request ){
   if (!$request->has(['nom', 'url', 'description'])) {
     session(['message' => 'SET all the input !']);
     return redirect('admin/formgame');
   }

   $nom=$request->input('nom');
   $url=$request->input('url');
   $description=$request->input('description');

   //On crée le jeu :
   $game = new VideoGames;
   $game->nom = $nom;
   $game->url = $url;
   $game->proprietaire = session('name');
   $game->description = $description;

   try {
       // On crée l'article dans la BDD
       $game->save();
   }
   catch (\Illuminate\Database\QueryException $e) {
       session(['message' => 'Game already created !']);
       return redirect('admin/formgame');
   }

   return redirect('admin/gamelist')->with('message','New game created !');
 }

 /**
  * Execute the deletegame function
  *
  * @param  \Illuminate\Http\Request  $request
  * @return \Illuminate\Http\Response
  */
  public function deletegame( Request $request, int $id ){
    // On détruit le jeu de la BDD
     VideoGames::destroy($id);

     return redirect('admin/gamelist')->with('message',"Game successfully deleted.");
  }
}
