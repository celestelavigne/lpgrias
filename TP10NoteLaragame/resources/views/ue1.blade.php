@extends('layout.app')

@section('titre','UE 1')

@section('main-menu')
  @parent
    <li><a href="../home">Accueil</a></li>
    <li><a href="../infospratiques">Informations pratiques</a></li>
    <li><a href="../descriptiongrias">Description générale de la licence pro. GRIAS</a></li>
    <li><a href="../accompagnementetudiants">Dispositif d'accompagnement des étudiants</a></li>
    <li><a href="../amenagementspedagogiques">Dispositif d'aménagements pédagogiques</a></li>
    <li><a href="../unitesenseignements">Unités d'enseignements</a></li>
    <li><a href="../enseignants">Equipe enseignante</a></li>
    <li class="actual-page"><a href="../signin">Cours et annales</a></li>
    <li><a href="../contact">Contact</a></li>
@endsection

@section('title-content',"Unité d’enseignement 1 : Microbiologie des infections associées aux soins")

@section('main-content')
  @parent
    <p class="greyboxfortable"><u><b><a href="welcome">Retour à la liste des unités d'enseignements</a></b></u></p>
    <h4>Responsable de l’UE :</h4>
    <p>Dr Céline MENARD</p>
    <p>Praticien hospitalier, pharmacien biologiste hygiéniste</p>
    <p>Laboratoire de Microbiologie Environnementale</p>
    <p>Hôpitaux Universitaires de Strasbourg</p>
    <p>Tél. : 03.69.55.14.29</p>
    <p><a href="mailto:celine.menard@chru-strasbourg.fr">celine.menard@<span class="oe_displaynone">null</span>chru-strasbourg.fr</a></p>

    <h4>Cours</h4>
    <ul>
      <li><u>Cours 1</u></li>
    </ul>

    <h4>Annales</h4>
    <ul>
      <li><u>Annale 1</u></li>
    </ul>
@endsection
