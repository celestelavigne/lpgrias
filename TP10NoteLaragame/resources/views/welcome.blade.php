@extends('layout.connectedapp')

@section('titre','Cours et annales')

@section('back')
  @parent
    <div class="backbox">
      <form action="signout" method="post">
        @csrf
        <label><img class="leftarrow" src="https://w31.skyoblique.fr/image/leftarrow.png" alt="Back arrow"><input value="Déconnexion" type="submit"></label>
      </form>
    </div>
@endsection

@section('title-content','Cours et Annales')

@section('main-content')
  @parent
    <table class="center">
      <tr class="greyboxfortable">
        <td><p><a href="ue1" class="link">UE 1 : Microbiologie des infections associées aux soins</a></p></td>
      </tr>
      <tr>
        <td><p><a href="ue2" class="link">UE 2 : Infections associées aux soins : définitions, épidémiologie, facteurs de risque</a></p></td>
      </tr>
      <tr class="greyboxfortable">
        <td><p><a href="ue3" class="link">UE 3 : Audit clinique ciblé et épidémiologie appliquée à la lutte contre les IAS</a></p></td>
      </tr>
      <tr>
        <td><p><a href="ue4" class="link">UE 4 : Prévention des infections associées aux soins</a></p></td>
      </tr>
      <tr class="greyboxfortable">
        <td><p><a href="ue5" class="link">UE 5 : Gestion des dispositifs médicaux et des locaux hospitaliers</a></p></td>
      </tr>
      <tr>
        <td><p><a href="ue6" class="link">UE 6 : Communication et management de projets</a></p></td>
      </tr>
      <tr class="greyboxfortable">
        <td><p><a href="ue7" class="link" class="link">UE 7 : Responsabilité médicale en matière d’infection associée aux soins</a></p></td>
      </tr>
      <tr>
        <td><p><a href="ue8" class="link">UE 8 : Qualité et gestion des risques dans les établissements de santé</a></p></td>
      </tr>
      <tr class="greyboxfortable">
        <td><p><a href="ue9" class="link">UE 9 : Pédagogie, informatique et anglais médical</a></p></td>
      </tr>
      <tr>
        <td><p><a href="memoires" class="link">Mémoires</a></p></td>
      </tr>
    </table>
    <?php if(session()->has('admin')) : ?>
      <h4>Ajouter un cours ou un annale</h4>
      <div class="fileinput">
        <form enctype="multipart/form-data" action="addfile" method="post">
          @csrf
            <input type="file" name="fichier"/>
            <input value="Envoi" type="submit">
            @include("shared.message")
        </form>
      </div>
    <?php endif; ?>
@endsection
