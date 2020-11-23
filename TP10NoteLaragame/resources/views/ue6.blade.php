@extends('layout.connectedapp')

@section('titre','UE 6')

@section('back')
  @parent
    <p class="backbox"><img class="leftarrow" src="https://w31.skyoblique.fr/image/leftarrow.png" alt="Back arrow"><a href="welcome" class="linkback">Retour à la liste des cours</a></p>
@endsection

@section('title-content',"Communication et management de projets")

@section('main-content')
  @parent
    <h4>Responsable de l’UE :</h4>
    <p>Mme Martine KAJOCH</p>
    <p><u><a href="mailto:mkajoch@yahoo.fr">mkajoch@yahoo.fr</a></u></p>
    
    <h4>Cours</h4>
    <ul>
      <li><u>Cours 1</u></li>
    </ul>

    <h4>Annales</h4>
    <p>Les sujets d’examen de l’année précédente vous ont été envoyés par mail.</p>
@endsection
