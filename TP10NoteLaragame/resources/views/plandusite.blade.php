@extends('layout.app')

@section('title-page','Plan du site')

@section('breadcrum')
  @parent
    <a href="home">Accueil</a> / <a class="actualBreadcrum" href="plandusite">Plan du site</a>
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
      <a href="contact">Contact</a>
@endsection

@section('title-content','Plan du site')

@section('main-content')
  @parent
	<ul style="margin-bottom: 35px;">
		<li><a href="home">Accueil</a></li>
        <li>La Licence Professionnelle GRIAS</li>
        <ul>
			    <li><a href="infospratiques">Informations pratiques</a></li>
			    <li><a href="descriptiongrias">Description générale de la licence pro. GRIAS</a></li>
			    <li><a href="accompagnementetudiants">Dispositif d'accompagnement des étudiants</a></li>
			    <li><a href="amenagementspedagogiques">Dispositif d'aménagements pédagogiques</a></li>
			    <li><a href="unitesenseignements">Unités d'enseignements</a></a></li>
			    <li><a href="enseignants">Equipe enseignante</a></li>
          <li><a style="color: #1692DA;" href="hebergement">Hébergement</a></li>
          <li><a style="color: #1692DA;" href="exposants">Exposants</a></li>
        </ul>
		<li><a href="admin/welcome">Cours et annales</a></li>
		<li><a href="contact">Contact</a></li>
		<li><a href="plandusite">Plan du site</a></li>
		<li><a href="mentionslegales">Mentions légales</a></li>
	</ul>
@endsection