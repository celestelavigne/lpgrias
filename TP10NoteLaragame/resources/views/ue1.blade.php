@extends('layout.connectedapp')

@section('titre','UE 1')

@section('back')
  @parent
    <p><a href="welcome" class="backbox"><img class="leftarrow" src="https://w31.skyoblique.fr/image/leftarrow.png" alt="Back arrow">Retour à la liste des cours</a></p>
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
    <p><u><a href="mailto:celine.menard@chru-strasbourg.fr">celine.menard@chru-strasbourg.fr</a></u></p>

    <h4>Cours</h4>
    <ul>
      <li><u>Cours 1</u></li>
    </ul>

    <h4>Annales</h4>
    <p>Les sujets d’examen de l’année précédente vous ont été envoyés par mail.</p>
@endsection
