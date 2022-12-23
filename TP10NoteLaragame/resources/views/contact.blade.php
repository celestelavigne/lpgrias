@extends('layout.app')

@section('title-page',"Contact")

@section('breadcrum')
  @parent
    <a href="home">Accueil</a> / <a class="actualBreadcrum" href="contact">Contact</a>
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
    <a href="admin/welcome">Cours et annales</a>
    <a href="contact" class="actual-page">Contact</a>
@endsection

@section('title-content',"Contact")

@section('main-content')
  @parent
  <p class="alertinfo">Cet espace est à votre disposition pour nous contacter, nous faire part de vos remarques ou de vos suggestions ou encore pour obtenir une information.</p>
  <form class="formcontact" action="contactservice" method="post">
    @csrf
    <label for="nomprenom"><input id="nomprenom" type="text" name="nomprenom" placeholder="Nom et Prénom*"></label>
    <label for="email"><input id="email" type="text" name="email" placeholder="Email*"></label>
    <label for="sujet"><input id="sujet" type="text" name="sujet" placeholder="Sujet*"></label>
    <label for="content"><textarea id="content" name="content" style="height:200px" placeholder="Message*"></textarea></label>
    <div class="g-recaptcha" data-sitekey="6Lc3pkciAAAAAH5NrJmroy3VUNu5_gcMt2irljKT"></div>
    <p><i>* Champs obligatoire à saisir pour contacter le service.</i></p>
    <input value="Envoi" type="submit">
    @include('shared.message')
  </form>
@endsection
