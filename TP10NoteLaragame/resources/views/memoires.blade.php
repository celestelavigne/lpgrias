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
      <?php if(session('message') === 'professeur' || session('role') === 'admin') : ?>
      <p>Ajouter un mémoire :</p>
      <div class="fileinput">
        <form enctype="multipart/form-data" action="addmemoire" method="post">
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
    <p>Vous pouvez parcourir la liste des mémoires ci-dessous :</p>
    <ul>
        <?php
        $files = App\Files::where('type','memoires')->where('ue','memoires')->get();
        foreach ($files as $file) : ?>
          <li>
            <form action='downloadfiles' method='post' class="accessFile">
            @csrf
              <?php echo "<input type='hidden' name='filepath' value='".$file->type ."/". $file->ue ."/". $file->name."'><input value='". $file->name . "' type='submit'>"?>
              @include('shared.message')
            </form>
          </li>
        <?php endforeach; ?>
    </ul>
@endsection
