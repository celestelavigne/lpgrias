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
    <div class="flexue">
      <div>
        <h4>Cours</h4>
        <?php if(session('role') === 'professeur' || session('role') === 'admin') : ?>
          <p>Ajouter un cours :</p>
          <p class="warninginfo">ATTENTION : Pas d'apostrophe (') ou de guillemets verticaux (") dans le nom du fichier.</p>
          <div class="fileinput">
            <form enctype="multipart/form-data" action="addcoursannalememoire" method="post">
              @csrf
                <input id="ue" name="ue" value="ue5" type="hidden">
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
          $files = App\Files::where('type','cours')->where('ue','ue5')->get();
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
                <input id="ue" name="ue" value="ue5" type="hidden">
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
          $files = App\Files::where('type','annales')->where('ue','ue5')->get();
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
        <p><b>Dr Julie SCHOLLER</b></br>
        Praticien hospitalier, pharmacien responsable de l’unité de stérilisation</br>
        Pharmacie – Stérilisation</br>
        Hôpitaux Universitaires de Strasbourg</br>
        Tél. : 03.69.55.11.49</br>
        <u><a href="mailto:julie.scholler@chru-strasbourg.fr">julie.scholler@chru-strasbourg.fr </a></u></p>
      </div> 
    </div>     
@endsection
