@extends('layout.connectedprofilapp')

@section('title-page', $username)

@section('breadcrum')
  @parent
    <a href="../welcome">Cours et annales</a> / 
    <a href="../utilisateurs">Utilisateurs</a> / 
    <a class='actualBreadcrum' href='../profil/{{ $username }}'>{{ $username }}</a>
@endsection

@section('title-content', $username)

@section('main-content')
  @parent
    @if ($userrole == 'admin' || $userrole == 'professeur')
      @php
        $nbCours = App\Files::where('poster', $username)->where('type','cours')->count();
        $nbAnnales = App\Files::where('poster', $username)->where('type','annales')->count();
        $nbMemoires = App\Files::where('poster', $username)->where('type','memoires')->count();
        echo '<div>
            <p><b>Statut : '.$userrole.'</b></br>
              '.$username.' a posté : '. $nbCours .' cours, '. $nbAnnales .' annale(s) et '. $nbMemoires .' mémoire(s).
            </p>
          </div>';
      @endphp
    @endif
    @isset($message)
      <p class="warninginfo">{{ $message }}</p>
    @endisset
    @if($userrole != 'admin')
      <div>
        <h4>Modifier son statut</h4>
        @include('shared.message')
        <div class="pannelUe myprofil" style="display: block;">
          <form class="formcontact" enctype="multipart/form-data" action="updateUserDatabase" method="post">
            @csrf
            <input id="username" name="username" value="{{ $username }}" type="hidden">
            <p>Sélectionner un nouveau statut : </p>
            <select name="roles" id="role-select">
              <option value="{{ $userrole }}" disabled selected hidden>{{ $userrole }}</option>
              <option value="public">public</option>
              <option value="élève">élève</option>
              <option value="professeur">professeur</option>
            </select>
            <button type='submit' class='button-pannel'>
              <img src='../../image/ic_validate.png' alt='Icone' class='button-pannel-icon'>
              Mettre à jour
            </button>
          </form>
        </div> 
        <h4>Supprimer l'utilisateur</h4>
        <div class="pannelUe myprofil" style="display: block;">
          <form class="formcontact" enctype="multipart/form-data" action="deleteanuser" method="post">
            @csrf
            <input id="username" name="username" value="{{ $username }}" type="hidden">
            <p>Si vous souhaitez supprimer {{ $username }}, <i style="color: #ff0000;">cette action est irréversible</i>, cliquez-ici : </p>
            <button type='submit' class='button-pannel'>
              <img src='../../image/ic_trash.png' alt='Icone' class='button-pannel-icon'>
              Supprimer
            </button>
          </form>
        </div>  
      </div>
    @endif
@endsection
