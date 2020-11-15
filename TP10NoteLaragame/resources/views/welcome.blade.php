@extends('layout.app')

@section('titre','Welcome')

@section('main-content')
  @parent
    <form class="login-form" action="signout" method="post">
      @csrf
      <h1>Hi,  {{ $name }} !</h1>
      <h2><i>(age : {{ $age }})</i></h2>
      <p>Change your password ? <a href="formpassword">It's here !</a></p>
      <p>Delete your session ? It's right <a href="deleteuser">HERE</a> !</p>
      <input value="disconect" type="submit">
      <p>Wanna see your game list ? It's right <a href="gamelist">here</a> !</p>
    </form>
@endsection
