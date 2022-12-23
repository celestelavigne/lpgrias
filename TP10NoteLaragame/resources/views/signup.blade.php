@extends('layout.app')

@section('title-page','Signup')

@section('breadcrum')
  @parent
    <a href="home">Accueil</a> / <a class="actualBreadcrum" href="admin/welcome">Cours et annales</a>
@endsection

@section('main-menu')
  @parent
    <a href="home">Accueil</a>
      <div class="dropdown">
        <button class="dropbtn">La Licence Professionnelle GRIAS</button>
        <div class="dropdown-content">
          <a href="infospratiques">Informations pratiques</a>
          <a href="descriptiongrias">Description générale de la licence pro. GRIAS</a>
          <a href="accompagnementetudiants">Dispositif d'accompagnement des étudiants</a>
          <a href="amenagementspedagogiques">Dispositif d'aménagements pédagogiques</a>
          <a href="unitesenseignements">Unités d'enseignements</a>
          <a href="enseignants">Equipe enseignante</a>
        </div>  
      </div>
    <a href="admin/welcome" class="actual-page">Cours et annales</a>
    <a href="contact">Contact</a>
@endsection

@section('title-content','Cours et Annales')

@section('main-content')
  @parent
    <div class="login-page">
      <div class="form">
        <form action="adduser" method="post">
          @csrf
          <p class="alertinfo">Inscrivez-vous et obtenez un accès à la section privée Cours et Annales. Pour cela, veuillez utiliser ce modèle pour créer votre login : 
            </br></br> <b style="font-size: 20px;"> DUPONT_Pierre </b> 
            </br></br> <i style="color: #ff0000;">Accents, espaces et caractères spéciaux sont à éviter</i>
          </p>
          <label for="name"><input id="name" type="text" name="name" placeholder="Identifiant" onkeydown="if(event.keyCode==32) return false;"></label>
          <label for="password"><input id="password" type="password" name="password" placeholder="Mot de passe" onkeydown="if(event.keyCode==32) return false;"></label>
          <label for="passwordConfirm"><input id="passwordConfirm" type="password" name="passwordConfirm" placeholder="Confirmer le mot de passe" onkeydown="if(event.keyCode==32) return false;"></label>
          <input value="Inscription" type="submit">
          <p>Vous avez un compte ? <u><a href="admin/welcome">Connectez-vous ici !</a></u></p>
          @include('shared.message')
        </form>
      </div>
    </div>
@endsection
