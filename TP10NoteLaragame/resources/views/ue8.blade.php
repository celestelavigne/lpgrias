@extends('layout.connectedapp')

@section('title-page','UE 8')

@section('breadcrum')
  @parent 
    <a href="welcome">Cours et annales</a> / 
    <a class="actualBreadcrum" href="ue8">
      UE 8 : Qualité et gestion des risques dans les établissements de santé
    </a>
@endsection

@section('title-content',"Qualité et gestion des risques dans les établissements de santé")

@section('main-content')
  @parent
    <?php if(session('role') === 'professeur' || session('role') === 'admin') : ?>
      @include('shared.message')
    <?php endif; ?>
    <h4>Responsable de l’UE :</h4>
    <p>Dr Michèle WOLF</p>
    <p>Maître de Conférences des Universités – Praticien hospitalier, pharmacologie<br>
    Directeur</p>
    <p>DRUACQ</p>
    <p>Hôpitaux Universitaires de Strasbourg</p>
    <p>Tél. : 03.88.11.68.80</p>
    <p><u><a href="mailto:michele.wolf@chru-strasbourg.fr">michele.wolf@chru-strasbourg.fr</a></u></p>

    <h4>Cours</h4>
    <?php if(session('role') === 'professeur' || session('role') === 'admin') : ?>
      <p>Ajouter un cours :</p>
      <div class="fileinput">
        <form enctype="multipart/form-data" action="addc8" method="post">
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
        $files = App\Files::where('type','cours')->where('ue','ue8')->get();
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
        <form enctype="multipart/form-data" action="adda8" method="post">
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
        $files = App\Files::where('type','annales')->where('ue','ue8')->get();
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
