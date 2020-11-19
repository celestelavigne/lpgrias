@extends('layout.connectedapp')

@section('titre','UE 8')

@section('back')
  @parent
    <p class="backbox"><img class="leftarrow" src="https://w31.skyoblique.fr/image/leftarrow.png" alt="Back arrow"><a href="welcome" class="linkback">Retour à la liste des cours</a></p>
@endsection

@section('title-content',"Qualité et gestion des risques dans les établissements de santé")

@section('main-content')
  @parent
    <h4>Responsable de l’UE :</h4>
    <p>Dr Michèle WOLF</p>
    <p>Maître de Conférences des Universités – Praticien hospitalier, pharmacologie<br>
    Directeur</p>
    <p>DRUACQ</p>
    <p>Hôpitaux Universitaires de Strasbourg</p>
    <p>Tél. : 03.88.11.68.80</p>
    <p><u><a href="mailto:michele.wolf@chru-strasbourg.fr">michele.wolf@chru-strasbourg.fr</a></u></p>
    
    <h4>Cours</h4>
    <ul>
      <li><u>Cours 1</u></li>
    </ul>

    <h4>Annales</h4>
    <p>Les sujets d’examen de l’année précédente vous ont été envoyés par mail.</p>
@endsection
