@extends('layout.connectedapp')

@section('title-page','UE 5')

@section('breadcrum')
  @parent 
    <a href="welcome">Cours et annales</a> / 
    <a class="actualBreadcrum" href="ue5">
      UE 5 : Gestion des dispositifs médicaux et des locaux hospitaliers
    </a>
@endsection

@section('title-content',"Gestion des dispositifs médicaux et des locaux hospitaliers")

@section('main-content')
  @parent
    <?php if(session('role') === 'professeur' || session('role') === 'admin') : ?>
      @include('shared.message')
    <?php endif; ?>
    <h4>Responsable de l’UE :</h4>
    <p>Dr Julie SCHOLLER</p>
    <p>Praticien hospitalier, pharmacien responsable de l’unité de stérilisation</p>
    <p>Pharmacie – Stérilisation</p>
    <p>Hôpitaux Universitaires de Strasbourg</p>
    <p>Tél. : 03.69.55.11.49</p>
    <p><u><a href="mailto:julie.scholler@chru-strasbourg.fr">julie.scholler@chru-strasbourg.fr </a></u></p>

    <h4>Cours</h4>
    <?php if(session('role') === 'professeur' || session('role') === 'admin') : ?>
      <p>Ajouter un cours :</p>
      <div class="fileinput">
        <form enctype="multipart/form-data" action="addc5" method="post">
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
        $files = App\Files::where('type','cours')->where('ue','ue5')->get();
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
        <form enctype="multipart/form-data" action="adda5" method="post">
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
        $files = App\Files::where('type','annales')->where('ue','ue5')->get();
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
