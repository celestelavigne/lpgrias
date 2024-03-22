@extends('layout.connectedapp')

@section('title-page','Mon profil')

@section('breadcrum')
  @parent
    <a href="welcome">Cours et annales</a> / 
    <a class="actualBreadcrum" href="myprofil">
      Mon profil
    </a>
@endsection

@section('title-content','Mon profil')

@section('main-content')
  @parent
    <div>
      <h4>{{ $name }}</h4>
      <p><b>Statut : {{ $role }}</b>
      <?php if(session('role') === 'admin' || session('role') === 'professeur') :
        $nbCours = App\Files::where('poster', session('name'))->where('type','cours')->count();
        $nbAnnales = App\Files::where('poster', session('name'))->where('type','annales')->count();
        $nbMemoires = App\Files::where('poster', session('name'))->where('type','memoires')->count();
        echo '</br>Vous avez posté : '. $nbCours .' cours, '. $nbAnnales .' annale(s) et '. $nbMemoires .' mémoire(s).'; 
      endif; ?></p>
    </div>
    <div>
      <h4>Modifier mes informations</h4>
      @include('shared.message')
      <button class="hidePannelButton">
        <img src='../image/ic_minus.png' alt='Icone' class='open-pannel-icon'>
        Pseudo
      </button>
      <div class="pannelUe myprofil" style="display: block;">
        <form class="formcontact" enctype="multipart/form-data" action="changepseudo" method="post">
          @csrf
          <p>Sélectionner un nouveau pseudo selon le modèle suivant : <b> DUPONT_Pierre </b> 
            </br> <i style="color: #ff0000;">Accents, espaces et caractères spéciaux sont à éviter</i>
          </p>
          <label for="pseudo"><input id="pseudo" type="text" name="pseudo" placeholder="Nouveau pseudo" onkeydown="if(event.keyCode==32) return false;"></label>
          <button type='submit' class='button-pannel'>
            <img src='../image/ic_validate.png' alt='Icone' class='button-pannel-icon'>
            Mettre à jour
          </button>
        </form>
      </div> 
      <button class="hidePannelButton">
        <img src='../image/ic_minus.png' alt='Icone' class='open-pannel-icon'>
        Mot de passe
      </button>
      <div class="pannelUe myprofil" style="display: block;">
        <form class="formcontact" enctype="multipart/form-data" action="changepassword" method="post">
          @csrf
          <p>Sélectionner un nouveau mot de passe :</p>
          <label for="password"><input id="password" type="password" name="password" placeholder="Nouveau mot de passe"></label>
          <label for="passwordConfirm"><input id="passwordConfirm" type="password" name="passwordConfirm" placeholder="Confirmation du nouveau mot de passe" onkeydown="if(event.keyCode==32) return false;"></label>
          <button type='submit' class='button-pannel'>
            <img src='../image/ic_validate.png' alt='Icone' class='button-pannel-icon'>
            Mettre à jour
          </button>
        </form>
      </div>  
      <h4>Supprimer mon compte</h4>
      <div class="pannelUe myprofil" style="display: block;">
        <form class="pannelAdd" enctype="multipart/form-data" action="deleteuser" method="post">
          @csrf
          <p>Si vous souhaitez supprimer votre compte, <b><i style="color: #ff0000;">cette action est irréversible</i></b>, cliquez-ici : </p>
          <button type='submit' class='button-pannel' style='margin-left: 7px;'>
            <img src='../../image/ic_trash.png' alt='Icone' class='button-pannel-icon'>
            Supprimer
          </button>
        </form>
      </div> 
    </div>
@endsection
