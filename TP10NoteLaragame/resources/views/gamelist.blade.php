@extends('layout.app')

@section('titre','Game List')

@section('main-content')
  @parent
    <p>Want to go back ? <a href="welcome">It's here !</a></p>
    <p>Add a new game ? <a href="formgame">It's here !</a></p>
    @foreach ( $games as $game )
        <h4>{{ $game->nom }}</h4>
        <figure>
          <img src="{{ $game->url }}" alt="Image du jeu {{ $game->nom }}">
        </figure>
        <p>{{ $game->description }}</p>
        <a href="deletegame/{{ $game->id }}">Delete game</a>
        <p class="alertinfo">@include('shared.message')<p>
    @endforeach
@endsection
