@extends('layout.connectedapp')

@section('title-page','Mémoires')

@section('breadcrum')
  @parent
    <a href="welcome">Cours et annales</a> / 
    <a class="actualBreadcrum" href="memoires">
      Mémoires
    </a>
@endsection

@section('back')
  @parent
    <p class="backbox"><img class="leftarrow" src="https://w31.skyoblique.fr/image/leftarrow.png" alt="Back arrow"><a href="welcome" class="linkback">Retour à la liste des cours</a></p>
@endsection

@section('title-content',"Mémoires")

@section('main-content')
  @parent
  <ul>
      <?php
      $files = App\Files::where('type','memoires')->where('ue','memoires')->get();
      foreach ($files as $file) : ?>
        <li>
          <form action='downloadfiles' method='post'>
          @csrf
            <?php echo "<input type='hidden' name='filepath' value='".$file->type ."/". $file->ue ."/". $file->name."'><input value='". $file->name . "' type='submit'>"?>
            @include('shared.message')
          </form>
        </li>
      <?php endforeach; ?>
  </ul>
@endsection
