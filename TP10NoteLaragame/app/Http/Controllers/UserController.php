<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\UserEloquent;
use App\VideoGames;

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
  * Show the infospratiques page
  *
  * @param  \Illuminate\Http\Request  $request
  * @return \Illuminate\Http\Response
  */
  public function descriptiongrias( Request $request ){
    return view('descriptiongrias');
  }
  /**
  * Show the infospratiques page
  *
  * @param  \Illuminate\Http\Request  $request
  * @return \Illuminate\Http\Response
  */
  public function accompagnementetudiants( Request $request ){
    return view('accompagnementetudiants');
  }
  /**
  * Show the infospratiques page
  *
  * @param  \Illuminate\Http\Request  $request
  * @return \Illuminate\Http\Response
  */
  public function amenagementspedagogiques( Request $request ){
    return view('amenagementspedagogiques');
  }
  /**
  * Show the infospratiques page
  *
  * @param  \Illuminate\Http\Request  $request
  * @return \Illuminate\Http\Response
  */
  public function unitesenseignements( Request $request ){
    return view('unitesenseignements');
  }
  /**
  * Show the infospratiques page
  *
  * @param  \Illuminate\Http\Request  $request
  * @return \Illuminate\Http\Response
  */
  public function enseignants( Request $request ){
    return view('enseignants');
  }
  /**
  * Show the infospratiques page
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
      ->with('message', session('message') ?? null)
      ->with('name', session('name'))
      ->with('age', session('age'));
  }

  /**
  * Show the signout page
  *
  * @param  \Illuminate\Http\Request  $request
  * @return \Illuminate\Http\Response
  */
  public function signout( Request $request ){
    $request->session()->flush();
    return redirect('signin');
  }

  /**
  * Show the formpassword page
  *
  * @param  \Illuminate\Http\Request  $request
  * @return \Illuminate\Http\Response
  */
  public function formpassword( Request $request ){
    return view('formpassword')
      ->with('message', session('message') ?? null)
      ->with('name', session('name'))
      ->with('age', session('age'));
  }

  /**htmlspecialchars
  * Execute the authenticate function
  *
  * @param  \Illuminate\Http\Request  $request
  * @return \Illuminate\Http\Response
  */
  public function authenticate( Request $request ){
    if (!$request->has(['name', 'password'])) {
      session(['message' => 'You must SET a name !']);
      return redirect('signin');
    }

    $name=$request->input('name');
    $password=$request->input('password');

    // On récupère l'utilisateur en BDD
    try {
        $login = UserEloquent::where('name',$name)->firstOrFail();
    }
    catch ( \Illuminate\Database\Eloquent\ModelNotFoundException $e ) {
        return redirect('signin')->with('message','Wrong login.');
    }

    if (!password_verify($password,$login->password)){
      session(['message' => 'Your login DOES NOT EXIST !']);
      return redirect('signin');
    }

    $request->session()->forget('message');
    session(['name' => $name]);
    session(['age' => $login->age]);
    return redirect('admin/welcome');
  }

   /**
  * Execute the adduser function
  *
  * @param  \Illuminate\Http\Request  $request
  * @return \Illuminate\Http\Response
  */
  public function adduser( Request $request ){
    if (!$request->has(['name', 'age', 'password', 'passwordConfirm'])) {
      session(['message' => 'SET all the input !']);
      return redirect('signup');
    }

    $name=$request->input('name');
    $age=$request->input('age');
    $password=$request->input('password');
    $passwordConfirm=$request->input('passwordConfirm');

    if($password != $passwordConfirm){
      session(['message' => 'CONFIRM correctly the 2 password !']);
      return redirect('signup');
    }

    //On crée l'utilisateur
    $user = new UserEloquent;
    $user->name = $name;
    $user->age = $age;
    $user->password = password_hash($password,PASSWORD_DEFAULT);

    try {
        // On crée l'utilisateur dans la BDD
        $user->save();
    }
    catch (\Illuminate\Database\QueryException $e) {
        return redirect('signup')->with('message','Login already used !');
    }

    return redirect('signin')->with('message','New user created !');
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
        session(['message' => 'SET all the input !']);
        return redirect('admin/formpassword');
      }
      $name=session('name');

      //Sécurisation des variables password :
      $password=$request->input('password');
      $passwordConfirm=$request->input('passwordConfirm');

      if($password != $passwordConfirm){
        session(['message' => 'CONFIRM correctly the 2 password !']);
        return redirect('admin/formpassword');
      }
      //On crée l'utilisateur
      $user = UserEloquent::where('name',$request->session()->get('name'))->first();
      $user->password = password_hash($password,PASSWORD_DEFAULT);
      try{
        $user->save();
      }
      catch (\Illuminate\Database\QueryException $e) {
          return redirect('signup')->with('message','Could not update password !');
      }
      // Si tout est ok, on retourne sur welcome
      return redirect('admin/welcome')->with('message',"Password successfully updated.");
    }

    /**
     * Execute the deleteuser function
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
     public function deleteuser( Request $request ){
       $all = VideoGames::where('proprietaire',$request->session()->get('name'))->get();
       foreach($all as $game){
         $game->delete();
       }

       // On détruit l'utilisateur de la BDD
        UserEloquent::destroy($request->session()->get('name'));

        // Si tout est ok, on détruit la session et retourne sur signin
        $request->session()->flush();
        return redirect('signin')->with('message',"Account successfully deleted.");
     }

     /**
      * Execute the changeage function
      *
      * @param  \Illuminate\Http\Request  $request
      * @return \Illuminate\Http\Response
      */
      public function changeage( Request $request ){
         //Vérifie l'utilisation des variables password :
         if (!$request->has(['age'])) {
           session(['message' => 'SET the input !']);
           return redirect('admin/formpassword');
         }
         $name=session('name');
         $age=$request->input('age');

         //On crée l'utilisateur
         $user = UserEloquent::where('name',$request->session()->get('name'))->first();
         $user->age = $age;

         try{
           $user->save();
         }
         catch (\Illuminate\Database\QueryException $e) {
             return redirect('signup')->with('message','Could not update age !');
         }
         // Si tout est ok, on retourne sur welcome
         return redirect('admin/welcome')
              ->with('message',"Age successfully updated.")
              ->with('age',$age);
       }

       /**htmlspecialchars
       * Execute the contactservice function
       *
       * @param  \Illuminate\Http\Request  $request
       * @return \Illuminate\Http\Response
       */
       public function contactservice( Request $request ){
         if (!$request->has(['nomprenom', 'email', 'sujet', 'content'])) {
           session(['message' => 'Veuillez remplir toutes les cases !']);
           return redirect('contact');
         }

         $nomprenom=$request->input('nomprenom');
         $email=$request->input('email');
         $sujet=$request->input('sujet');
         $content=$request->input('content');
         $headers = array(
           'From' => $email,
           'Reply-To' => $email,
           'X-Mailer' => 'PHP/' . phpversion()
         );
         $to='jacques.debruges57820@gmail.com';

         try{
           mail($to, $sujet, $content, $headers);
         }
         catch ( Exception $e ) {
             return redirect('contact')->with('message',"Votre mail n'a pas pu être envoyé !");
         }

         return redirect('contact')->with('message','Votre mail a bien été envoyé.');
       }
}
