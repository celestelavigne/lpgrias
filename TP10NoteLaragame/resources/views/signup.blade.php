@extends('layout.app')

@section('title','Signup')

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

@section('main-content')
  @parent
    <div class="login-page">
      <div class="form">
        <form class="login-form" action="adduser" method="post">
          @csrf
          <h3>Signup into LP GRIAS :</h3>
          <label for="name"><input id="name" type="text" name="name" placeholder="name"></label>
          <label for="age"><input id="age" type="number" name="age" placeholder="age"></label>
          <label for="password"><input id="password" type="password" name="password" placeholder="password"></label>
          <label for="passwordConfirm"><input id="passwordConfirm" type="password" name="passwordConfirm" placeholder="password again"></label>
          <input value="create" type="submit">
          <p>You have an account ? <a href="signin">Signin here !</a></p>
          <p class="alertinfo">@include('shared.message')<p>
        </form>
      </div>
    </div>
@endsection
