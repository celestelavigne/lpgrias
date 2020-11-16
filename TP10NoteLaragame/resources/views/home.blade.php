@extends('layout.app')

@section('titre','LP GRIAS')

@section('main-menu')
  @parent
    <li class="actual-page"><a href="home">Accueil</a></li>
    <li><a href="signin">Informations pratiques</a></li>
    <li><a href="signup">Description générale de la licence pro. GRIAS</a></li>
    <li><a href="signin">Dispositif d'accompagnement des étudiants</a></li>
    <li><a href="signin">Dispositif d'aménagements pédagogiques</a></li>
    <li><a href="signup">Unités d'enseignements</a></li>
    <li><a href="signin">Equipe enseignante</a></li>
    <li><a href="signin">Cours et annales</a></li>
    <li><a href="signup">Contact</a></li>
@endsection

@section('main-content')
  @parent
    <h3>Accueil LP GRIAS</h3>
@endsection
