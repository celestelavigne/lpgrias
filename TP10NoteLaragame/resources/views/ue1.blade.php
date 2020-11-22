@extends('layout.connectedapp')

@section('titre','UE 1')

@section('back')
  @parent
    <p class="backbox"><img class="leftarrow" src="https://w31.skyoblique.fr/image/leftarrow.png" alt="Back arrow"><a href="welcome" class="linkback">Retour à la liste des cours</a></p>
@endsection

@section('title-content',"Microbiologie des infections associées aux soins")

@section('main-content')
  @parent
    <h4>Responsable de l’UE :</h4>
    <p>Dr Céline MENARD</p>
    <p>Praticien hospitalier, pharmacien biologiste hygiéniste</p>
    <p>Laboratoire de Microbiologie Environnementale</p>
    <p>Hôpitaux Universitaires de Strasbourg</p>
    <p>Tél. : 03.69.55.14.29</p>
    <p><u><a href="mailto:celine.menard@chru-strasbourg.fr">celine.menard@chru-strasbourg.fr</a></u></p>

    <h4>Cours</h4>
    <ul>
        <?php
        $files = App\Files::where('type','cours')->where('ue','ue1')->get();
        foreach ($files as $file) {
          echo "<li>
                  <form action='downloadfiles' method='post'>
                  @csrf
                  <input type='hidden' name='filepath' value='".$file->type ."/". $file->ue ."/". $file->name."'>
                  ". $file->name . "
                  <input value='Télécharger' type='submit'>
                </form>
              </li>";
        }
        ?>
        </ul>
        @include('shared.message')
    </form>

    <h4>Annales</h4>
    <p>Les sujets d’examen de l’année précédente vous ont été envoyés par mail.</p>
@endsection
