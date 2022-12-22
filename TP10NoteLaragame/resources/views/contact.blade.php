@extends('layout.app')

@section('title-page',"Contact")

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
    <a href="admin/welcome">Cours et annales</a>
    <a href="contact" class="actual-page">Contact</a>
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
