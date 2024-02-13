@extends('layout.connectedapp')

@section('title-page','Mémoires')

@section('breadcrum')
  @parent
    <a href="welcome">Cours et annales</a> / 
    <a class="actualBreadcrum" href="memoires">
      Mémoires
    </a>
@endsection

@section('title-content',"Mémoires")

@section('main-content')
  @parent
    <?php if(session('role') === 'professeur' || session('role') === 'admin') : ?>
      @include('shared.message')
      <p>Ajouter un mémoire :</p>
      <p class="warninginfo">ATTENTION : Pas d'apostrophe (') ou de guillemets verticaux (") dans le nom du fichier.</p>
      <div class="fileinput">
        <form enctype="multipart/form-data" action="addcoursannalememoire" method="post">
          @csrf
            <input id="ue" name="ue" value="memoires" type="hidden">
            <input id="type" name="type" value="memoires" type="hidden">
            <input class="custom-file-input" type="file" name="fichier">
            <input class="formcontact" value="Importer" type="submit">
            <div class="progress">
                <div class="bar"></div>
                <div class="percent"></div>
            </div>
        </form>
      </div>
    <?php endif; ?>
    <p>Vous pouvez parcourir la liste des mémoires ci-dessous :</p>
    <div class="downloadfiles">
      <?php
      $files = App\Files::where('type','memoires')->where('ue','memoires')->get();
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
@endsection
