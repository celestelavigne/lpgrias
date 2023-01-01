@extends('layout.connectedapp')

@section('title-page','UE 2')

@section('breadcrum')
  @parent
    <a href="welcome">Cours et annales</a> / 
    <a class="actualBreadcrum" href="ue2">
      UE 2 : Infections associées aux soins : définitions, épidémiologie, facteurs de risque
    </a>
@endsection

@section('title-content',"Infections associées aux soins : définitions, épidémiologie, facteurs de risque")

@section('main-content')
  @parent
    <?php if(session('role') === 'professeur' || session('role') === 'admin') : ?>
      @include('shared.message')
    <?php endif; ?>
    <h4>Responsable de l’UE :</h4>
    <p>Dr Céline HERNANDEZ</p>
    <p>Praticien hospitalier, médecin biologiste hygiéniste</p>
    <p>Equipe Opérationnelle d’Hygiène</p>
    <p>Hôpitaux Universitaires de Strasbourg</p>
    <p>Tél. : 03.69.55.15.11</p>
    <p><u><a href="mailto:celine.hernandez@chru-strasbourg.fr">celine.hernandez@chru-strasbourg.fr</a></u></p>

    <h4>Cours</h4>
    <?php if(session('role') === 'professeur' || session('role') === 'admin') : ?>
      <p>Ajouter un cours :</p>
      <div class="fileinput">
        <form enctype="multipart/form-data" action="addc2" method="post">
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
        $files = App\Files::where('type','cours')->where('ue','ue2')->get();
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
        <form enctype="multipart/form-data" action="adda2" method="post">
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
        $files = App\Files::where('type','annales')->where('ue','ue2')->get();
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
