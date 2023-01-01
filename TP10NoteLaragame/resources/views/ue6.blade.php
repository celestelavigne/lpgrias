@extends('layout.connectedapp')

@section('title-page','UE 6')

@section('breadcrum')
  @parent 
    <a href="welcome">Cours et annales</a> / 
    <a class="actualBreadcrum" href="ue6">
      UE 6 : Communication et management de projets
    </a>
@endsection

@section('title-content',"Communication et management de projets")

@section('main-content')
  @parent
    <?php if(session('role') === 'professeur' || session('role') === 'admin') : ?>
      @include('shared.message')
    <?php endif; ?>
    <h4>Responsable de l’UE :</h4>
    <p>Mme Martine KAJOCH</p>
    <p><u><a href="mailto:mkajoch@yahoo.fr">mkajoch@yahoo.fr</a></u></p>

    <h4>Cours</h4>
    <?php if(session('role') === 'professeur' || session('role') === 'admin') : ?>
      <p>Ajouter un cours :</p>
      <div class="fileinput">
        <form enctype="multipart/form-data" action="addc6" method="post">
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
        $files = App\Files::where('type','cours')->where('ue','ue6')->get();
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
        <form enctype="multipart/form-data" action="adda6" method="post">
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
        $files = App\Files::where('type','annales')->where('ue','ue6')->get();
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
