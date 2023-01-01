@extends('layout.connectedapp')

@section('title-page','UE 9')

@section('breadcrum')
  @parent
    <a href="welcome">Cours et annales</a> / 
    <a class="actualBreadcrum" href="ue9">
      UE 9 : Pédagogie, informatique et anglais médical
    </a>
@endsection

@section('title-content',"Pédagogie, informatique et anglais médical")

@section('main-content')
  @parent
    <?php if(session('role') === 'professeur' || session('role') === 'admin') : ?>
      @include('shared.message')
    <?php endif; ?>
    <h4>Responsable de l’UE :</h4>
    <p>Béatrice TURCAN</p>
    <p>Cadre supérieur de santé hygiéniste</p>
    <p>Equipe Opérationnelle d’Hygiène</p>
    <p>Hôpitaux Universitaires de Strasbourg</p>
    <p>Tél. : 03.69.55.15.14</p>
    <p><u><a href="mailto:beatrice.turcan@chru-strasbourg.fr">beatrice.turcan@chru-strasbourg.fr</a></u></p>

    <h4>Cours</h4>
    <?php if(session('role') === 'professeur' || session('role') === 'admin') : ?>
      <p>Ajouter un cours :</p>
      <div class="fileinput">
        <form enctype="multipart/form-data" action="addc9" method="post">
          @csrf
            <input class="custom-file-input" type="file" name="fichier">
            <input class="formcontact" value="Importer" type="submit">
            <div class="progress">
                <div class="bar"></div>
                <div class="percent"></div>
            </div>
        </form>
      </div>
    <?php endif; ?>
    <ul>
        <?php
        $files = App\Files::where('type','cours')->where('ue','ue9')->get();
        foreach ($files as $file) : ?>
          <li>
            <form action='downloadfiles' method='post'>
            @csrf
              <?php echo "<input type='hidden' name='filepath' value='".$file->type ."/". $file->ue ."/". $file->name."'><input value='". $file->name . "' type='submit'>"?>
            </form>
          </li>
        <?php endforeach; ?>
    </ul>

    <h4>Annales</h4>
    <?php if(session('role') === 'professeur' || session('role') === 'admin') : ?>
      <p>Ajouter un annale :</p>
      <div class="fileinput">
        <form enctype="multipart/form-data" action="adda9" method="post">
          @csrf
            <input class="custom-file-input" type="file" name="fichier">
            <input class="formcontact" value="Importer" type="submit">
            <div class="progress">
                <div class="bar"></div>
                <div class="percent"></div>
            </div>
        </form>
      </div>
    <?php endif; ?>
    <ul>
        <?php
        $files = App\Files::where('type','annales')->where('ue','ue9')->get();
        foreach ($files as $file) : ?>
          <li>
            <form action='downloadfiles' method='post'>
            @csrf
              <?php echo "<input type='hidden' name='filepath' value='".$file->type ."/". $file->ue ."/". $file->name."'><input value='". $file->name . "' type='submit'>"?>
            </form>
          </li>
        <?php endforeach; ?>
    </ul>
@endsection
