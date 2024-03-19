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
    <div>
      <h4>Responsable de l’UE</h4>
      <p><b>Dr Céline HERNANDEZ</b></br>
      Praticien hospitalier, médecin biologiste hygiéniste</br>
      Equipe Opérationnelle d’Hygiène</br>
      Hôpitaux Universitaires de Strasbourg</br>
      Tél. : 03.69.55.15.11</br>
      <u><a href="mailto:celine.hernandez@chru-strasbourg.fr">celine.hernandez@chru-strasbourg.fr</a></u></p>
    </div>
    <?php if(session('role') === 'professeur' || session('role') === 'admin') : ?>
      @include('shared.message')
    <?php endif; ?>
    <div>
      <h4>Cours</h4>
      <?php if(session('role') === 'professeur' || session('role') === 'admin') : ?>
        <p>Ajouter un cours :</p>
        <p class="alertinfo">ATTENTION : Pas d'apostrophe (') ou de guillemets verticaux (") dans le nom du fichier.</p>
        <div class="fileinput">
          <form class="pannelAdd" enctype="multipart/form-data" action="addcoursannalememoire" method="post">
            @csrf
              <input id="ue" name="ue" value="ue2" type="hidden">
              <input id="type" name="type" value="cours" type="hidden">
              <input class="custom-file-input" type="file" name="fichier">
              <button type='submit' class='button-pannel'>
                <img src='../image/ic_file_upload.png' alt='Icone' class='button-pannel-icon'>
                Importer
              </button>
              <div class="progress">
                  <div class="bar"></div>
                  <div class="percent"></div>
              </div>
          </form>
        </div>
      <?php endif; ?>
      <?php $files = App\Files::where('type','cours')->where('ue','ue2')->get();
      if(!$files->isEmpty()) : ?>
        <p>Vous pouvez parcourir la liste des cours ci-dessous :</p>
        <div class="downloadfiles">
          <?php foreach ($files as $file) : ?>
            <div>
              <form action='downloadfiles' method='post'>
              @csrf
              <?php
              $extension = pathinfo($file->name, PATHINFO_EXTENSION);
              switch ($extension) {
                case 'pdf':
                    $icone = 'ic_pdf.png';
                    break;
                case 'doc':
                case 'docx':
                    $icone = 'ic_docx.png';
                    break;
                case 'ppt':
                case 'pptx':  
                    $icone = 'ic_ppt.png';
                    break;
                case 'xlsx':
                    $icone = 'ic_xlsx.png';   
                    break; 
                case 'jpg':
                    $icone = 'ic_jpg.png';
                    break;
                case 'jpeg':
                    $icone = 'ic_jpeg.png';
                    break;
                case 'png':
                    $icone = 'ic_png.png';
                    break;
                case 'txt':
                    $icone = 'ic_txt.png';
                    break;
                case 'mp3':
                    $icone = 'ic_mp3.png';
                    break;
                case 'mp4':
                    $icone = 'ic_mp4.png';
                    break;    
                default:
                    $icone = 'icoDownload.png';
                    break;
              }
              echo "<input type='hidden' name='filepath' value='".$file->type ."/". $file->ue ."/". $file->name."'>
                <input type='hidden' name='page' value='". $file->ue ."'>
                <button type='submit' class='download-file-submit'>
                  <img src='../image/". $icone ."' alt='Icone' class='download-file-icon'>
                  ". $file->name . "
                </button>"?>
              </form>
              <?php if((session('name') === $file->poster && session('role') === 'professeur') || session('role') === 'admin') : ?>
                <form action='deletefile' method='post'>
                  @csrf
                  <?php
                  echo "<input type='hidden' name='filepath' value='".$file->type ."/". $file->ue ."/". $file->name."'>
                  <input type='hidden' name='fileid' value='".$file->id."'>
                  <input type='hidden' name='page' value='". $file->ue ."'>
                  <button type='submit' class='remove-file-submit'>
                    <img src='../image/ic_remove.png' alt='Icone' class='remove-file-icon'>
                  </button>"?>
                </form>
              <?php endif; ?>
          </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
      <h4>Annales</h4>
      <?php if(session('role') === 'professeur' || session('role') === 'admin') : ?>
        <p>Ajouter un annale :</p>
        <p class="alertinfo">ATTENTION : Pas d'apostrophe (') ou de guillemets verticaux (") dans le nom du fichier.</p>
        <div class="fileinput">
          <form class="pannelAdd" enctype="multipart/form-data" action="addcoursannalememoire" method="post">
            @csrf
              <input id="ue" name="ue" value="ue2" type="hidden">
              <input id="type" name="type" value="annales" type="hidden">
              <input class="custom-file-input" type="file" name="fichier">
              <button type='submit' class='button-pannel'>
                <img src='../image/ic_file_upload.png' alt='Icone' class='button-pannel-icon'>
                Importer
              </button>
              <div class="progress">
                  <div class="bar"></div>
                  <div class="percent"></div>
              </div>
          </form>
        </div>
      <?php endif; ?>
      <?php $files = App\Files::where('type','annales')->where('ue','ue2')->get();
      if(!$files->isEmpty()) : ?>
        <p>Vous pouvez parcourir la liste des annales ci-dessous :</p>
        <div class="downloadfiles">
          <?php foreach ($files as $file) : ?>
            <div>
              <form action='downloadfiles' method='post'>
              @csrf
              <?php
              $extension = pathinfo($file->name, PATHINFO_EXTENSION);
              switch ($extension) {
                case 'pdf':
                    $icone = 'ic_pdf.png';
                    break;
                case 'doc':
                case 'docx':
                    $icone = 'ic_docx.png';
                    break;
                case 'ppt':
                case 'pptx':  
                    $icone = 'ic_ppt.png';
                    break;
                case 'xlsx':
                    $icone = 'ic_xlsx.png';   
                    break; 
                case 'jpg':
                    $icone = 'ic_jpg.png';
                    break;
                case 'jpeg':
                    $icone = 'ic_jpeg.png';
                    break;
                case 'png':
                    $icone = 'ic_png.png';
                    break;
                case 'txt':
                    $icone = 'ic_txt.png';
                    break;
                case 'mp3':
                    $icone = 'ic_mp3.png';
                    break;
                case 'mp4':
                    $icone = 'ic_mp4.png';
                    break;    
                default:
                    $icone = 'icoDownload.png';
                    break;
              }
              echo "<input type='hidden' name='filepath' value='".$file->type ."/". $file->ue ."/". $file->name."'>
                <input type='hidden' name='page' value='". $file->ue ."'>
                <button type='submit' class='download-file-submit'>
                  <img src='../image/". $icone ."' alt='Icone' class='download-file-icon'>
                  ". $file->name . "
                </button>"?>
              </form>
              <?php if((session('name') === $file->poster && session('role') === 'professeur') || session('role') === 'admin') : ?>
                <form action='deletefile' method='post'>
                  @csrf
                  <?php
                  echo "<input type='hidden' name='filepath' value='".$file->type ."/". $file->ue ."/". $file->name."'>
                  <input type='hidden' name='fileid' value='".$file->id."'>
                  <input type='hidden' name='page' value='". $file->ue ."'>
                  <button type='submit' class='remove-file-submit'>
                    <img src='../image/ic_remove.png' alt='Icone' class='remove-file-icon'>
                  </button>"?>
                </form>
              <?php endif; ?>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
@endsection
