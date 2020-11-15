@extends('layout.app')

@section('titre','Welcome')

@section('main-content')
  @parent
    <form class="login-form" action="signout" method="post">
      @csrf
      <h3>Hi,  {{ $name }} !</h3>
      <h4><i>(age : {{ $age }})</i></h4>
      <p>Change your password ? <a href="formpassword">It's here !</a></p>
      <p>Delete your session ? It's right <a href="deleteuser">HERE</a> !</p>
      <input value="disconect" type="submit">
      <p>Wanna see your game list ? It's right <a href="gamelist">here</a> !</p>
    </form>
@endsection
