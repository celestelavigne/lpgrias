@extends('layout.connectedapp')

@section('titre','UE 3')

@section('back')
  @parent
    <p class="backbox"><img class="leftarrow" src="https://w31.skyoblique.fr/image/leftarrow.png" alt="Back arrow"><a href="welcome" class="linkback">Retour à la liste des cours</a></p>
@endsection

@section('title-content',"Audit clinique ciblé et épidémiologie appliquée à la lutte contre les IAS")

@section('main-content')
  @parent
    <h4>Responsable de l’UE :</h4>
    <p>Dr Jacinthe FOEGLE</p>
    <p>Praticien hospitalier, médecin épidémiologiste hygiéniste</p>
    <p>Equipe Opérationnelle d’Hygiène</p>
    <p>Hôpitaux Universitaires de Strasbourg</p>
    <p>Tél. : 03.69.55.15.12</p>
    <p><u><a href="mailto:jacinthe.foegle@chru-strasbourg.fr">jacinthe.foegle@chru-strasbourg.fr</a></u></p>

    <h4>Cours</h4>
    <ul>
      <li><u>Cours 1</u></li>
    </ul>

    <h4>Annales</h4>
    <p>Les sujets d’examen de l’année précédente vous ont été envoyés par mail.</p>
@endsection
