@extends('layout.app')

@section('title-page','Cours et Annales')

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
        <form action="authenticate" method="post">
          @csrf
          <p class="alertinfo"><b>Accès réservé aux enseignants et aux étudiants</b></p>
          <label for="name"><input id="name" value="{{ old('name') }}" type="text" name="name" placeholder="Identifiant" onkeydown="if(event.keyCode==32) return false;"></label>
          <label for="password"><input id="password" value="{{ old('password') }}" type="password" name="password" placeholder="Mot de passe" onkeydown="if(event.keyCode==32) return false;"></label>
          <input value="Connexion" type="submit">
          <p>Vous n'avez pas de compte ? <u><a href="signup">Inscrivez-vous !</a></u></p>
          @include('shared.message')
        </form>
      </div>
    </div>
@endsection
