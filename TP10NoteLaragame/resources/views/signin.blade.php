@extends('layout.app')

@section('title','Cours et Annales')

@section('main-menu')
  @parent
    <li><a href="home">Accueil</a></li>
    <li><a href="infospratiques">Informations pratiques</a></li>
    <li><a href="descriptiongrias">Description générale de la licence pro. GRIAS</a></li>
    <li><a href="accompagnementetudiants">Dispositif d'accompagnement des étudiants</a></li>
    <li><a href="amenagementspedagogiques">Dispositif d'aménagements pédagogiques</a></li>
    <li><a href="unitesenseignements">Unités d'enseignements</a></li>
    <li><a href="enseignants">Equipe enseignante</a></li>
    <li class="actual-page"><a href="signin">Cours et annales</a></li>
    <li><a href="contact">Contact</a></li>
@endsection

@section('title-content','Cours et Annales')

@section('main-content')
  @parent
    <div class="login-page">
      <div class="form">
        <form class="login-form" action="authenticate" method="post">
          @csrf
          <p class="alertinfo"><b>Accès réservé seuls aux enseignants et aux étudiants :</b></p>
          <label for="name"><input id="name" value="{{ old('name') }}" type="text" name="name" placeholder="Identifiant"></label>
          <label for="password"><input id="password" value="{{ old('password') }}" type="password" name="password" placeholder="Mot de passe"></label>
          <input value="Connexion" type="submit">
          <p>Vous n'avez pas de compte ? <u><a href="signup">Inscrivez-vous !</a></u></p>
          <p class="alertinfo">@include('shared.message')<p>
        </form>
      </div>
    </div>
@endsection
