@extends('layout.app')

@section('titre','Signup')

@section('main-content')
  @parent
    <form class="login-form" action="adduser" method="post">
      @csrf
      <h1>Signup into Skyman :</h1>
      <label for="name"><input id="name" type="text" name="name" placeholder="name"></label>
      <label for="age"><input id="age" type="number" name="age" placeholder="age"></label>
      <label for="password"><input id="password" type="password" name="password" placeholder="password"></label>
      <label for="passwordConfirm"><input id="passwordConfirm" type="password" name="passwordConfirm" placeholder="password again"></label>
      <input value="create" type="submit">
      <p>You have an account ? <a href="signin">Signin here !</a></p>
    </form>
@endsection
