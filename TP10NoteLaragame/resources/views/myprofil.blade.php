@extends('layout.connectedapp')

@section('title-page','Mon profil')

@section('breadcrum')
  @parent
    <a href="welcome">Cours et annales</a> / 
    <a class="actualBreadcrum" href="myprofil">
      Mon profil
    </a>
@endsection

@section('title-content','Mon profil')

@section('main-content')
  @parent
    <div>
      <h4>{{ $name }}</h4>
      <p><b>{{ $role }}</b></p>
    </div>
    <div>
      <h4>Modifier mon profil</h4>
      @include('shared.message')
      <button class="hidePannelButton">
        <img src='../image/ic_plus.png' alt='Icone' class='open-pannel-icon'>
        Mot de passe
      </button>
      <div class="pannelUe myprofil" style="display: none;">
        <form enctype="multipart/form-data" action="changepassword" method="post">
          @csrf
          <label for="password"><input id="password" type="password" name="password" placeholder="new password"></label>
          <label for="passwordConfirm"><input id="passwordConfirm" type="password" name="passwordConfirm" placeholder="password again"></label>
          <input value="Mettre à jour" type="submit">
        </form>
      </div>  
    </div>
@endsection
