<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\UserEloquent;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
  /**
  * Show the home page
  *
  * @param  \Illuminate\Http\Request  $request
  * @return \Illuminate\Http\Response
  */
  public function home( Request $request ){
    return view('home');
  }
  /**
  * Show the infospratiques page
  *
  * @param  \Illuminate\Http\Request  $request
  * @return \Illuminate\Http\Response
  */
  public function infospratiques( Request $request ){
    return view('infospratiques');
  }
  /**
  * Show the descriptiongrias page
  *
  * @param  \Illuminate\Http\Request  $request
  * @return \Illuminate\Http\Response
  */
  public function descriptiongrias( Request $request ){
    return view('descriptiongrias');
  }
  /**
  * Show the accompagnementetudiants page
  *
  * @param  \Illuminate\Http\Request  $request
  * @return \Illuminate\Http\Response
  */
  public function accompagnementetudiants( Request $request ){
    return view('accompagnementetudiants');
  }
  /**
  * Show the amenagementspedagogiques page
  *
  * @param  \Illuminate\Http\Request  $request
  * @return \Illuminate\Http\Response
  */
  public function amenagementspedagogiques( Request $request ){
    return view('amenagementspedagogiques');
  }
  /**
  * Show the unitesenseignements page
  *
  * @param  \Illuminate\Http\Request  $request
  * @return \Illuminate\Http\Response
  */
  public function unitesenseignements( Request $request ){
    return view('unitesenseignements');
  }
  /**
  * Show the enseignants page
  *
  * @param  \Illuminate\Http\Request  $request
  * @return \Illuminate\Http\Response
  */
  public function enseignants( Request $request ){
    return view('enseignants');
  }
  /**
  * Show the plandusite page
  *
  * @param  \Illuminate\Http\Request  $request
  * @return \Illuminate\Http\Response
  */
  public function plandusite( Request $request ){
    return view('plandusite');
  }
  /**
  * Show the mentionslegales page
  *
  * @param  \Illuminate\Http\Request  $request
  * @return \Illuminate\Http\Response
  */
  public function mentionslegales( Request $request ){
    return view('mentionslegales');
  }
  /**
  * Show the contact page
  *
  * @param  \Illuminate\Http\Request  $request
  * @return \Illuminate\Http\Response
  */
  public function contact( Request $request ){
    return view('contact')->with('message', session('message') ?? null);
  }
  /**
  * Show the signin page
  *
  * @param  \Illuminate\Http\Request  $request
  * @return \Illuminate\Http\Response
  */
  public function signin( Request $request ){
    return view('signin')->with('message', session('message') ?? null);
  }

  /**
  * Show the signup page
  *
  * @param  \Illuminate\Http\Request  $request
  * @return \Illuminate\Http\Response
  */
  public function signup( Request $request ){
    return view('signup')->with('message', session('message') ?? null);
  }

  /**
  * Show the welcome page
  *
  * @param  \Illuminate\Http\Request  $request
  * @return \Illuminate\Http\Response
  */
  public function welcome( Request $request ){
    return view('welcome')
      ->with('name', session('name') ?? null)
      ->with('message', session('message') ?? null);
  }

  /**
  * Show the ue1 page
  *
  * @param  \Illuminate\Http\Request  $request
  * @return \Illuminate\Http\Response
  */
  public function ue1( Request $request ){
    if(session('role') === 'public' || session('role') === 'stagiaire')
      return redirect('admin/welcome')->with('message', "Vous n'avez pas les droits pour accéder à cet UE !");
    else
      return view('ue1')->with('message', session('message') ?? null);
  }

  /**
  * Show the ue2 page
  *
  * @param  \Illuminate\Http\Request  $request
  * @return \Illuminate\Http\Response
  */
  public function ue2( Request $request ){
    if(session('role') === 'public' || session('role') === 'stagiaire')
      return redirect('admin/welcome')->with('message', "Vous n'avez pas les droits pour accéder à cet UE !");
    else
      return view('ue2')->with('message', session('message') ?? null);
  }

  /**
  * Show the ue3 page
  *
  * @param  \Illuminate\Http\Request  $request
  * @return \Illuminate\Http\Response
  */
  public function ue3( Request $request ){
    if(session('role') === 'public' || session('role') === 'stagiaire')
      return redirect('admin/welcome')->with('message', "Vous n'avez pas les droits pour accéder à cet UE !");
    else
      return view('ue3')->with('message', session('message') ?? null);
  }

  /**
  * Show the ue4 page
  *
  * @param  \Illuminate\Http\Request  $request
  * @return \Illuminate\Http\Response
  */
  public function ue4( Request $request ){
    if(session('role') === 'public')
      return redirect('admin/welcome')->with('message', "Vous n'avez pas les droits pour accéder à cet UE !");
    else
      return view('ue4')->with('message', session('message') ?? null);
  }

  /**
  * Show the ue5 page
  *
  * @param  \Illuminate\Http\Request  $request
  * @return \Illuminate\Http\Response
  */
  public function ue5( Request $request ){
    if(session('role') === 'public' || session('role') === 'stagiaire')
      return redirect('admin/welcome')->with('message', "Vous n'avez pas les droits pour accéder à cet UE !");
    else
      return view('ue5')->with('message', session('message') ?? null);
  }

  /**
  * Show the ue6 page
  *
  * @param  \Illuminate\Http\Request  $request
  * @return \Illuminate\Http\Response
  */
  public function ue6( Request $request ){
    if(session('role') === 'public' || session('role') === 'stagiaire')
      return redirect('admin/welcome')->with('message', "Vous n'avez pas les droits pour accéder à cet UE !");
    else
      return view('ue6')->with('message', session('message') ?? null);
  }

  /**
  * Show the ue7 page
  *
  * @param  \Illuminate\Http\Request  $request
  * @return \Illuminate\Http\Response
  */
  public function ue7( Request $request ){
    if(session('role') === 'public' || session('role') === 'stagiaire')
      return redirect('admin/welcome')->with('message', "Vous n'avez pas les droits pour accéder à cet UE !");
    else
      return view('ue7')->with('message', session('message') ?? null);
  }

  /**
  * Show the ue8 page
  *
  * @param  \Illuminate\Http\Request  $request
  * @return \Illuminate\Http\Response
  */
  public function ue8( Request $request ){
    if(session('role') === 'public' || session('role') === 'stagiaire')
      return redirect('admin/welcome')->with('message', "Vous n'avez pas les droits pour accéder à cet UE !");
    else
      return view('ue8')->with('message', session('message') ?? null);
  }

  /**
  * Show the ue9 page
  *
  * @param  \Illuminate\Http\Request  $request
  * @return \Illuminate\Http\Response
  */
  public function ue9( Request $request ){
    if(session('role') === 'public' || session('role') === 'stagiaire')
      return redirect('admin/welcome')->with('message', "Vous n'avez pas les droits pour accéder à cet UE !");
    else
      return view('ue9')->with('message', session('message') ?? null);
  }

  /**
  * Show the memoires page
  *
  * @param  \Illuminate\Http\Request  $request
  * @return \Illuminate\Http\Response
  */
  public function memoires( Request $request ){
    if(session('role') === 'public' || session('role') === 'stagiaire')
      return redirect('admin/welcome')->with('message', "Vous n'avez pas les droits pour accéder aux mémoires !");
    else
      return view('memoires')->with('message', session('message') ?? null);
  }

  /**
  * Show the utilisateurs page
  *
  * @param  \Illuminate\Http\Request  $request
  * @return \Illuminate\Http\Response
  */
  public function utilisateurs( Request $request ){
    if(session('role') === 'admin') 
      return view('utilisateurs')->with('message', session('message'));
    else
      return redirect('admin/welcome')->with('message', "Vous n'avez pas les droits pour accéder à la liste des utilisateurs !");  
  }

  /**
  * Show the profil document
  *
  * @param  $username
  * @return \Illuminate\Http\Response
  */
  public function profil($username){
    $user = UserEloquent::where('name', $username)->first();
    if(session('role') === 'admin' && $user !== null) {
      return view('profil')
          ->with('message', session('message'))
          ->with('username', $username)
          ->with('userrole', $user->role);
    } else
      return redirect('admin/welcome')->with('message', "Vous n'avez pas les droits pour accéder à cette page !"); 
  }

  /**
  * Redirect if profil only
  *
  * @param  \Illuminate\Http\Request  $request
  * @return \Illuminate\Http\Response
  */
  public function profilonly( Request $request ){
    return redirect('admin/welcome')->with('message', "Vous n'avez pas les droits pour accéder à cette page !"); 
  }

  /**
  * Show the signout page
  *
  * @param  \Illuminate\Http\Request  $request
  * @return \Illuminate\Http\Response
  */
  public function signout( Request $request ){
    $request->session()->flush();
    return redirect('signin')->with('message', 'Déconnecté avec succès.');
  }

  /**
  * Show the monprofil page
  *
  * @param  \Illuminate\Http\Request  $request
  * @return \Illuminate\Http\Response
  */
  public function monprofil( Request $request ){
    return view('monprofil')
      ->with('message', session('message') ?? null)
      ->with('name', session('name'))
      ->with('role', session('role'));
  }

  /**htmlspecialchars
  * Execute the authenticate function
  *
  * @param  \Illuminate\Http\Request  $request
  * @return \Illuminate\Http\Response
  */
  public function authenticate( Request $request ){
    if (!$request->has(['name', 'password'])) {
      session(['message' => 'Veuillez remplir toutes les cases.']);
      return redirect('signin');
    }

    $name=$request->input('name');
    $password=$request->input('password');

    // On récupère l'utilisateur en BDD
    try {
        $login = UserEloquent::where('name',$name)->firstOrFail();
    }
    catch ( \Illuminate\Database\Eloquent\ModelNotFoundException $e ) {
        return redirect('signin')->with('message','Identifiant incorrect.');
    }

    if (!password_verify($password,$login->password)){
      session(['message' => 'Mot de passe incorrect.']);
      return redirect('signin');
    }

    $request->session()->forget('message');

    //Envoi des variables à travers la session()
    $role=$login->role;
    if($role === 'public'){
      session(['message' => "Veuillez patienter jusqu'à la mise à jour de votre rôle par un administrateur afin de devenir élève ou professeur."]);
    }
    session(['role' => $role]);
    session(['name' => $name]);
    return redirect('admin/welcome');
 }

   /**
  * Execute the adduser function
  *
  * @param  \Illuminate\Http\Request  $request
  * @return \Illuminate\Http\Response
  */
  public function adduser( Request $request ){
    if (!$request->has(['name', 'password', 'passwordConfirm'])) {
      session(['message' => 'Veuillez remplir toutes les cases.']);
      return redirect('signup');
    }

    $name=$request->input('name');
    $password=$request->input('password');
    $passwordConfirm=$request->input('passwordConfirm');

    if($password != $passwordConfirm){
      session(['message' => 'Les deux mot de passes ne correspondent pas.']);
      return redirect('signup');
    }

    //On crée l'utilisateur
    $user = new UserEloquent;
    $user->name = $name;
    $user->password = password_hash($password,PASSWORD_DEFAULT);

    try {
        // On crée l'utilisateur dans la BDD
        $user->save();
    }
    catch (\Illuminate\Database\QueryException $e) {
        return redirect('signup')->with('message','Cet identifiant est déjà utilisé.');
    }

    return redirect('signin')->with('message','Nouvel utilisateur créé.');
  }

    /**
   * Execute the changepseudo function
   *
   * @param  \Illuminate\Http\Request  $request
   * @return \Illuminate\Http\Response
   */
  public function changepseudo( Request $request ){
    //Vérifie l'utilisation de la variable pseudo :
    if (!$request->has(['pseudo'])) {
      session(['message' => 'Veuillez remplir la case dédiée au nouveau pseudo.']);
      return redirect('admin/monprofil');
    }
    $name=session('name');

    //Sécurisation des variables password :
    $pseudo=$request->input('pseudo');

    if($name === $pseudo){
      session(['message' => "Veuillez choisir un pseudo différent de l'actuel."]);
      return redirect('admin/monprofil');
    }
    //On crée l'utilisateur
    $user = UserEloquent::where('name',$request->session()->get('name'))->first();
    $user->name = $pseudo;
    try{
      $user->save();
    }
    catch (\Illuminate\Database\QueryException $e) {
        return redirect('admin/monprofil')->with('message',"Erreur : Le pseudo n'a pas pu être changé.");
    }
    // Si tout est ok, on retourne sur notre profil
    session(['name' => $pseudo]);
    return redirect('admin/monprofil')->with('message',"Pseudo changé avec succès.");
}

  /**
   * Execute the changepassword function
   *
   * @param  \Illuminate\Http\Request  $request
   * @return \Illuminate\Http\Response
   */
  public function changepassword( Request $request ){
      //Vérifie l'utilisation des variables password :
      if (!$request->has(['password', 'passwordConfirm'])) {
        session(['message' => 'Veuillez remplir toutes les cases.']);
        return redirect('admin/monprofil');
      }
      $name=session('name');

      //Sécurisation des variables password :
      $password=$request->input('password');
      $passwordConfirm=$request->input('passwordConfirm');

      if($password != $passwordConfirm){
        session(['message' => 'Les deux mot de passes ne correspondent pas.']);
        return redirect('admin/monprofil');
      }
      //On crée l'utilisateur
      $user = UserEloquent::where('name',$request->session()->get('name'))->first();
      $user->password = password_hash($password,PASSWORD_DEFAULT);
      try{
        $user->save();
      }
      catch (\Illuminate\Database\QueryException $e) {
          return redirect('admin/monprofil')->with('message',"Erreur : Le mot de passe n'a pas pu être changé.");
      }
      // Si tout est ok, on retourne sur notre profil
      return redirect('admin/monprofil')->with('message',"Mot de passe changé avec succès.");
  }

  /**htmlspecialchars
   * Execute the contactservice function
   *
   * @param  \Illuminate\Http\Request  $request
   * @return \Illuminate\Http\Response
   */
  public function contactservice( Request $request ){
    if (!$request->has(['nomprenom', 'email', 'sujet', 'content','g-recaptcha-response'])) {
      session(['message' => 'Veuillez remplir toutes les cases.']);
      return redirect('contact');
    }

    $nomprenom=$request->input('nomprenom');
    $email=$request->input('email');
    $sujet=$request->input('sujet');
    $content=$request->input('content');
    $captcha=$request->input('g-recaptcha-response');

    if(!isset($nomprenom, $email, $sujet, $content)){
      session(['message' => 'Veuillez remplir toutes les cases !']);
      return redirect('contact');
    }

    $secretKey = "6Lc3pkciAAAAAO8PWNHAKB5m4LY9Rr4aL-jfIiYs";
    $ip = $_SERVER['REMOTE_ADDR'];
    // post request to server
    $url = 'https://www.google.com/recaptcha/api/siteverify?secret=' . urlencode($secretKey) .  '&response=' . urlencode($captcha);
    $response = file_get_contents($url);
    $responseKeys = json_decode($response,true);
    // should return JSON with success as true
    if(!$responseKeys["success"]) {
      session(['message' => 'Captcha invalide, votre mail ne sera pas envoyé.']);
      return redirect('contact');
    }

    $headers = array(
      'From' => $email,
      'Reply-To' => $email,
      'X-Mailer' => 'PHP/' . phpversion()
    );
    $to='contactpcigrias@gmail.com';

    try{
      mail($to, $sujet, $content, $headers);
    }
    catch ( Exception $e ) {
        return redirect('contact')->with('message',"Votre mail n'a pas pu être envoyé !");
    }

    return redirect('contact')->with('message','Votre mail a bien été envoyé.');
  }

  /**
  * Met à jour la BDD des utilisateurs
  *
  * @param  \Illuminate\Http\Request  $request
  * @return \Illuminate\Http\Response
  */
  public function updateUserDatabase( Request $request ){
    if(session('role') === 'admin') {
      if (!$request->has(['username', 'roles'])) {
        session(['message' => "Impossible de mettre à jour le rôle de l'utilisateur."]);
        return redirect('admin/utilisateurs');
      }
      
      $name=$request->input('username');
      $roleOfUser=$request->input('roles');
      if(empty($roleOfUser)){
        session(['message' => "Aucun rôle n'a été selectionné pour ".$name]);
        return redirect('admin/profil/'.$name);
      }

      //Récupération de la BDD
      try{
        $utilisateur=UserEloquent::where('name',$name)->first();
      }
      catch (\Illuminate\Database\QueryException $e) {
          return redirect('admin/profil/'.$name)->with('message',"Erreur : ".$name." ne peut pas être récupéré pour mise à jour !");
      }

      if($utilisateur->role === $roleOfUser) {
        return redirect('admin/profil/'.$name)
          ->with('message', "Veuillez sélectionner un statut différent de celui qu'il possède déjà !")
          ->with('username', $name)
          ->with('userrole', $utilisateur->role);
      } else {
        //Mise à jour dans la BDD
        try{
          $utilisateur->role = $roleOfUser;
          $utilisateur->save();
        }
        catch (\Illuminate\Database\QueryException $e) {
            return redirect('admin/profil/'.$name)
              ->with('message', "Erreur : ".$name." ne peut pas changer de statut !")
              ->with('username', $name)
              ->with('userrole', $utilisateur->role);
        }
        /*Log::info('Message : '.$message);*/
        return redirect('admin/profil/'.$name)
          ->with('message', "Statut mis à jour correctement.")
          ->with('username', $name)
          ->with('userrole', $utilisateur->role);
      }
    } else {
      return redirect('admin/welcome')->with('message',"Vous n'êtes pas autorisé à effectuer cette action !");
    }
  }

  /**
  * Execute the deleteuser function
  *
  * @param  \Illuminate\Http\Request  $request
  * @return \Illuminate\Http\Response
  */
  public function deleteanuser( Request $request ){
    if(session('role') === 'admin') {
      if (!$request->has(['username'])) {
        session(['message' => "Impossible de supprimer l'utilisateur."]);
        return redirect('admin/utilisateurs');
      }
      
      $name=$request->input('username');

      //Récupération de la BDD
      try{
        $utilisateur=UserEloquent::where('name',$name)->first();
      }
      catch (\Illuminate\Database\QueryException $e) {
          return redirect('admin/profil/'.$name)->with('message',"Erreur : ".$name." ne peut pas être récupéré pour suppression !");
      }
      
      //Suppression   dans la BDD
      try{
        $utilisateur->delete();
      }
      catch (\Illuminate\Database\QueryException $e) {
          return redirect('admin/utilisateurs')->with('message',"Erreur : L'utilisateur ne peut pas être supprimé !");
      }

      // Si tout est ok, on retourne sur la page des utilisateurs
      return redirect('admin/utilisateurs')->with('message',"Utilisateur supprimé avec succès.");
    } else {
      return redirect('admin/welcome')->with('message',"Vous n'êtes pas autorisé à effectuer cette action !");
    }
  }

  /**
  * Execute the deleteuser function to delete local user
  *
  * @param  \Illuminate\Http\Request  $request
  * @return \Illuminate\Http\Response
  */
  public function deleteuser( Request $request ){
    // On détruit l'utilisateur de la BDD
    UserEloquent::destroy($request->session()->get('name'));

    // Si tout est ok, on détruit la session et retourne sur signin
    $request->session()->flush();
    return redirect('signin')->with('message',"Identifiant supprimé avec succès.");
  }
}
