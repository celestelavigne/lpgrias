@extends('layout.connectedapp')

@section('titre','UE 5')

@section('back')
  @parent
    <p class="backbox"><img class="leftarrow" src="https://w31.skyoblique.fr/image/leftarrow.png" alt="Back arrow"><a href="welcome" class="linkback">Retour à la liste des cours</a></p>
@endsection

@section('title-content',"Gestion des dispositifs médicaux et des locaux hospitaliers")

@section('main-content')
  @parent
    <h4>Responsable de l’UE :</h4>
    <p>Dr Julie SCHOLLER</p>
    <p>Praticien hospitalier, pharmacien responsable de l’unité de stérilisation</p>
    <p>Pharmacie – Stérilisation</p>
    <p>Hôpitaux Universitaires de Strasbourg</p>
    <p>Tél. : 03.69.55.11.49</p>
    <p><u><a href="mailto:julie.scholler@chru-strasbourg.fr">julie.scholler@chru-strasbourg.fr </a></u></p>

    <h4>Cours</h4>
    <ul>
      <li><u>Cours 1</u></li>
    </ul>

    <h4>Annales</h4>
    <p>Les sujets d’examen de l’année précédente vous ont été envoyés par mail.</p>
@endsection
