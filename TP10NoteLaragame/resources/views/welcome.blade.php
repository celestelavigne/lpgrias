@extends('layout.app')

@section('titre','Cours et annales')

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
    <form class="formcontact" action="signout" method="post">
      @csrf
      <p>Vous souhaitez <u><a href="formpassword">changer votre mot de passe</a></u>?</p>
      <input value="Déconnexion" type="submit">
      @include('shared.message')
    </form>
@endsection
