@extends('layout.connectedapp')

@section('title-page','UE 6')

@section('breadcrum')
  @parent 
    <a href="welcome">Cours et annales</a> / 
    <a class="actualBreadcrum" href="ue6">
      UE 6 : Communication et management de projets
    </a>
@endsection

@section('back')
  @parent
    <p class="backbox"><img class="leftarrow" src="../image/leftarrow.png" alt="Back arrow"><a href="welcome" class="linkback">Retour à la liste des cours</a></p>
@endsection

@section('title-content',"Communication et management de projets")

@section('main-content')
  @parent
    <h4>Responsable de l’UE :</h4>
    <p>Mme Martine KAJOCH</p>
    <p><u><a href="mailto:mkajoch@yahoo.fr">mkajoch@yahoo.fr</a></u></p>

    <h4>Cours</h4>
    <ul>
        <?php
        $files = App\Files::where('type','cours')->where('ue','ue6')->get();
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
        $files = App\Files::where('type','annales')->where('ue','ue6')->get();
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
