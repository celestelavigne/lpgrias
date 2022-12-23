@extends('layout.connectedapp')

@section('title-page','UE 9')

@section('breadcrum')
  @parent
    <a href="welcome">Cours et annales</a> / 
    <a class="actualBreadcrum" href="ue9">
      UE 9 : Pédagogie, informatique et anglais médical
    </a>
@endsection

@section('back')
  @parent
    <p class="backbox"><img class="leftarrow" src="../image/leftarrow.png" alt="Back arrow"><a href="welcome" class="linkback">Retour à la liste des cours</a></p>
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
        <?php
        $files = App\Files::where('type','cours')->where('ue','ue9')->get();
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
        $files = App\Files::where('type','annales')->where('ue','ue9')->get();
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
