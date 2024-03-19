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
    @include('shared.message')
    <button class="hidePannelButton">
      <img src='../image/ic_plus.png' alt='Icone' class='open-pannel-icon'>
      Modifier votre mot de passe
    </button>
    <div class="pannelUe" style="display: none;">
      <form class="login-form" enctype="multipart/form-data" action="changepassword" method="post">
        @csrf
        <p>{{ $name }}, write your new password :</p><br>
        <label for="password"><input id="password" type="password" name="password" placeholder="new password"></label>
        <label for="passwordConfirm"><input id="passwordConfirm" type="password" name="passwordConfirm" placeholder="password again"></label>
        <input value="change" type="submit">
      </form>
    </div>  
@endsection
