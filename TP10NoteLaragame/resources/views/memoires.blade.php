@extends('layout.connectedapp')

@section('titre','Mémoires')

@section('back')
  @parent
    <p class="backbox"><img class="leftarrow" src="https://w31.skyoblique.fr/image/leftarrow.png" alt="Back arrow"><a href="welcome" class="linkback">Retour à la liste des cours</a></p>
@endsection

@section('title-content',"Mémoires")

@section('main-content')
  @parent
    <p>Liste des mémoires antérieurs</p>
    <p>CONSIGNES</p>
@endsection
