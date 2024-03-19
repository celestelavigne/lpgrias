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
    <form class="login-form" action="changepassword" method="post">
      @csrf
      <p>{{ $name }}, write your new password :</p><br>
      <label for="password"><input id="password" type="password" name="password" placeholder="new password"></label>
      <label for="passwordConfirm"><input id="passwordConfirm" type="password" name="passwordConfirm" placeholder="password again"></label>
      <input value="change" type="submit">
      <p>Want to go back ? <a href="welcome">It's here !</a></p>
      @include('shared.message')
@endsection
