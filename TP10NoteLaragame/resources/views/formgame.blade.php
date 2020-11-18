@extends('layout.app')

@section('titre','New Game')

@section('main-content')
  @parent
    <form class="login-form" action="addgame" method="post">
      @csrf
      <p>{{ $name}}, add a new game :</p><br>
      <label for="nom"><input id="nom" type="text" name="nom" placeholder="nom"></label>
      <label for="url"><input id="url" type="text" name="url" placeholder="url"></label>
      <label for="description"><input id="description" type="text" name="description" placeholder="description"></label>
      <input value="add" type="submit">
      <p>Want to go back ? <a href="gamelist">It's here !</a></p>
      <p class="alertinfo">@include('shared.message')<p>
    </form>
@endsection
