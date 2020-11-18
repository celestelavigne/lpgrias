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
    <form class="login-form" action="signout" method="post">
      @csrf
      <h3>Hi,  {{ $name }} !</h3>
      <h4><i>(age : {{ $age }})</i></h4>
      <p>Change your password ? <a href="formpassword">It's here !</a></p>
      <p>Delete your session ? It's right <a href="deleteuser">HERE</a> !</p>
      <input value="disconect" type="submit">
      <p>Wanna see your game list ? It's right <a href="gamelist">here</a> !</p>
      <p class="alertinfo">@include('shared.message')<p>
    </form>
@endsection
