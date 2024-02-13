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
    <div class="flexue">
      <div>
        <h4>Cours</h4>
        <?php if(session('role') === 'professeur' || session('role') === 'admin') : ?>
          <p>Ajouter un cours :</p>
          <p class="warninginfo">ATTENTION : Pas d'apostrophe (') ou de guillemets verticaux (") dans le nom du fichier.</p>
          <div class="fileinput">
            <form enctype="multipart/form-data" action="addcoursannalememoire" method="post">
              @csrf
                <input id="ue" name="ue" value="ue8" type="hidden">
                <input id="type" name="type" value="cours" type="hidden">
                <input class="custom-file-input" type="file" name="fichier">
                <input class="formcontact" value="Importer" type="submit">
                <div class="progress">
                    <div class="bar"></div>
                    <div class="percent"></div>
                </div>
            </form>
          </div>
        <?php endif; ?>
        <p>Vous pouvez parcourir la liste des cours ci-dessous :</p>
        <div class="downloadfiles">
          <?php
          $files = App\Files::where('type','cours')->where('ue','ue8')->get();
          foreach ($files as $file) : ?>
            <div>
              <p><?php echo "<b>- $file->name</b>"?></p>
              <form action='downloadfiles' method='post'>
              @csrf
              <?php echo "<input type='hidden' name='filepath' value='".$file->type ."/". $file->ue ."/". $file->name."'>
                <input type='image' src='../image/icoDownload.png' alt='Submit' value='". $file->name . "' class='oppacityAnim' style='padding: 3px;width: 35px;height: 35px;'>"?>
              </form>
            </div>
          <?php endforeach; ?>
        </div>

        <h4>Annales</h4>
        <?php if(session('role') === 'professeur' || session('role') === 'admin') : ?>
          <p>Ajouter un annale :</p>
          <p class="warninginfo">ATTENTION : Pas d'apostrophe (') ou de guillemets verticaux (") dans le nom du fichier.</p>
          <div class="fileinput">
            <form enctype="multipart/form-data" action="addcoursannalememoire" method="post">
              @csrf
                <input id="ue" name="ue" value="ue8" type="hidden">
                <input id="type" name="type" value="annales" type="hidden">
                <input class="custom-file-input" type="file" name="fichier">
                <input class="formcontact" value="Importer" type="submit">
                <div class="progress">
                    <div class="bar"></div>
                    <div class="percent"></div>
                </div>
            </form>
          </div>
        <?php endif; ?>
        <p>Vous pouvez parcourir la liste des annales ci-dessous :</p>
        <div class="downloadfiles">
          <?php
          $files = App\Files::where('type','annales')->where('ue','ue8')->get();
          foreach ($files as $file) : ?>
            <div>
              <p><?php echo "<b>- $file->name</b>"?></p>
              <form action='downloadfiles' method='post'>
              @csrf
              <?php echo "<input type='hidden' name='filepath' value='".$file->type ."/". $file->ue ."/". $file->name."'>
                <input type='image' src='../image/icoDownload.png' alt='Submit' value='". $file->name . "' class='oppacityAnim' style='padding: 3px;width: 35px;height: 35px;'>"?>
              </form>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
      <div style="margin-left: 10px;">
        <h4>Responsable de l’UE</h4>
        <p><b>Dr Michèle WOLF</b></br>
        Maître de Conférences des Universités – Praticien hospitalier, pharmacologie</br>
        Directeur</br>
        DRUACQ</br>
        Hôpitaux Universitaires de Strasbourg</br>
        Tél. : 03.88.11.68.80</br>
        <u><a href="mailto:michele.wolf@chru-strasbourg.fr">michele.wolf@chru-strasbourg.fr</a></u></p>
      </div>
    </div>
@endsection
