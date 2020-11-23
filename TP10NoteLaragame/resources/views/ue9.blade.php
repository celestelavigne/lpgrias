@extends('layout.connectedapp')

@section('titre','UE 9')

@section('back')
  @parent
    <p class="backbox"><img class="leftarrow" src="https://w31.skyoblique.fr/image/leftarrow.png" alt="Back arrow"><a href="welcome" class="linkback">Retour à la liste des cours</a></p>
@endsection

@section('title-content',"Pédagogie, informatique et anglais médical")

@section('main-content')
  @parent
    <h4>Responsable de l’UE :</h4>
    <p>Béatrice TURCAN</p>
    <p>Cadre supérieur de santé hygiéniste</p>
    <p>Equipe Opérationnelle d’Hygiène</p>
    <p>Hôpitaux Universitaires de Strasbourg</p>
    <p>Tél. : 03.69.55.15.14</p>
    <p><u><a href="mailto:beatrice.turcan@chru-strasbourg.fr">beatrice.turcan@chru-strasbourg.fr</a></u></p>
    
    <h4>Cours</h4>
    <ul>
      <li><u>Cours 1</u></li>
    </ul>

    <h4>Annales</h4>
    <p>Les sujets d’examen de l’année précédente vous ont été envoyés par mail.</p>
@endsection
