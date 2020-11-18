@extends('layout.app')

@section('titre','New Password')

@section('main-content')
  @parent
    <form class="login-form" action="changepassword" method="post">
      @csrf
      <p>{{ $name }}, write your new password :</p><br>
      <label for="password"><input id="password" type="password" name="password" placeholder="new password"></label>
      <label for="passwordConfirm"><input id="passwordConfirm" type="password" name="passwordConfirm" placeholder="password again"></label>
      <input value="change" type="submit">
      <p>Want to go back ? <a href="welcome">It's here !</a></p>
    </form>
    <form class="login-form" action="changeage" method="post">
      @csrf
      <p>{{ $name }}, write your new age :</p><br>
      <label for="age"><input id="age" type="number" name="age" placeholder="{{ $age }}"></label>
      <input value="change" type="submit">
      <p class="alertinfo">@include('shared.message')<p>
    </form>
@endsection
