@extends('layout.app')

@section('title-page',"Contact")

@section('main-menu')
  @parent
      <li><a href="home">Accueil</a></li>
      <li><a href="infospratiques">Informations pratiques</a></li>
      <li><a href="descriptiongrias">Description générale de la licence pro. GRIAS</a></li>
      <li><a href="accompagnementetudiants">Dispositif d'accompagnement des étudiants</a></li>
      <li><a href="amenagementspedagogiques">Dispositif d'aménagements pédagogiques</a></li>
      <li><a href="unitesenseignements">Unités d'enseignements</a></li>
      <li><a href="enseignants">Equipe enseignante</a></li>
      <li><a href="admin/welcome">Cours et annales</a></li>
      <li class="actual-page"><a href="contact">Contact</a></li>
@endsection

@section('title-content',"Contact")

@section('main-content')
  @parent
  <p class="alertinfo">Cet espace est à votre disposition pour nous contacter, nous faire part de vos remarques ou de vos suggestions ou encore pour obtenir une information.</p>
  <form class="formcontact" action="contactservice" method="post">
    @csrf
    <label for="nomprenom"><b>Nom et Prénom *</b><input id="nomprenom" type="text" name="nomprenom"></label>
    <label for="email"><b>E-mail *</b><input id="email" type="text" name="email"></label>
    <label for="sujet"><b>Sujet *</b><input id="sujet" type="text" name="sujet"></label>
    <label for="content"><b>Message *</b><textarea id="content" name="content" style="height:200px"></textarea></label>
    <div class="g-recaptcha" data-sitekey="6Lc3pkciAAAAAH5NrJmroy3VUNu5_gcMt2irljKT"></div>
    <p><i>* Champs obligatoire à saisir pour contacter le service.</i></p>
    <input value="Envoi" type="submit">
    @include('shared.message')
  </form>
@endsection
