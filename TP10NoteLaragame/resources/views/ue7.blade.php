@extends('layout.connectedapp')

@section('title-page','UE 7')

@section('breadcrum')
  @parent
    <a href="welcome">Cours et annales</a> / 
    <a class="actualBreadcrum" href="ue7">
      UE 7 : Responsabilité médicale en matière d’infection associée aux soins
    </a>
@endsection

@section('back')
  @parent
    <p class="backbox"><img class="leftarrow" src="../image/leftarrow.png" alt="Back arrow"><a href="welcome" class="linkback">Retour à la liste des cours</a></p>
@endsection

@section('title-content',"Responsabilité médicale en matière d’infection associée aux soins")

@section('main-content')
  @parent
    <h4>Responsable de l’UE :</h4>
    <p>Pr Dominique d’Ambra</p>
    <p>Professeur des Universités</p>
    <p>Faculté de droit, de sciences politiques et de gestion</p>
    <p>Avocat à la Cour d’appel de Colmar</p>
    <p>Tél. : 03.89.41.25.22</p>
    <p><u><a href="mailto:dominique.dambra@unistra.fr">dominique.dambra@unistra.fr</a></u></p>

    <h4>Cours</h4>
    <ul>
        <?php
        $files = App\Files::where('type','cours')->where('ue','ue7')->get();
        foreach ($files as $file) : ?>
          <li>
            <form action='downloadfiles' method='post'>
            @csrf
              <?php echo "<input type='hidden' name='filepath' value='".$file->type ."/". $file->ue ."/". $file->name."'><input value='". $file->name . "' type='submit'>"?>
              @include('shared.message')
            </form>
          </li>
        <?php endforeach; ?>
    </ul>

    <h4>Annales</h4>
    <p>Les sujets d’examen de l’année précédente vous ont été envoyés par mail.</p>
    <ul>
        <?php
        $files = App\Files::where('type','annales')->where('ue','ue7')->get();
        foreach ($files as $file) : ?>
          <li>
            <form action='downloadfiles' method='post'>
            @csrf
              <?php echo "<input type='hidden' name='filepath' value='".$file->type ."/". $file->ue ."/". $file->name."'><input value='". $file->name . "' type='submit'>"?>
              @include('shared.message')
            </form>
          </li>
        <?php endforeach; ?>
    </ul>
@endsection
