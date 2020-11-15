@extends('layout.app')

@section('titre','Login')

@section('main-content')
  @parent
    <form class="login-form" action="authenticate" method="post">
      @csrf
      <h1>Skyman's login :</h1>
      <label for="name"><input id="name" value="{{ old('name') }}" type="text" name="name" placeholder="name"></label>
      <label for="password"><input id="password" value="{{ old('password') }}" type="password" name="password" placeholder="password"></label>
      <input value="Login" type="submit">
      <p>You don't have an account ? <a href="signup">Signup here !</a></p>
    </form>
@endsection
