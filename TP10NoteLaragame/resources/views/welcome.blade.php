@extends('layout.app')

@section('titre','Cours et annales')

@section('main-menu')
  @parent
    <li><a href="../home">Accueil</a></li>
    <li><a href="../infospratiques">Informations pratiques</a></li>
    <li><a href="../descriptiongrias">Description générale de la licence pro. GRIAS</a></li>
    <li><a href="../accompagnementetudiants">Dispositif d'accompagnement des étudiants</a></li>
    <li><a href="../amenagementspedagogiques">Dispositif d'aménagements pédagogiques</a></li>
    <li><a href="../unitesenseignements">Unités d'enseignements</a></li>
    <li><a href="../enseignants">Equipe enseignante</a></li>
    <li class="actual-page"><a href="../signin">Cours et annales</a></li>
    <li><a href="../contact">Contact</a></li>
@endsection

@section('title-content','Cours et Annales')

@section('main-content')
  @parent
    <table>
      <tr class="greyboxfortable">
        <td><p><a href="ue1">UE 1 : Microbiologie des infections associées aux soins</a></p></td>
      </tr>
      <tr>
        <td><p><a href="ue2">UE 2 : Infections associées aux soins : définitions, épidémiologie, facteurs de risque</a></p></td>
      </tr>
      <tr class="greyboxfortable">
        <td><p><a href="ue3">UE 3 : Audit clinique ciblé et épidémiologie appliquée à la lutte contre les IAS</a></p></td>
      </tr>
      <tr>
        <td><p><a href="ue4">UE 4 : Prévention des infections associées aux soins</a></p></td>
      </tr>
      <tr class="greyboxfortable">
        <td><p><a href="ue5">UE 5 : Gestion des dispositifs médicaux et des locaux hospitaliers</a></p></td>
      </tr>
      <tr>
        <td><p><a href="ue6">UE 6 : Communication et management de projets</a></p></td>
      </tr>
      <tr class="greyboxfortable">
        <td><p><a href="ue7">UE 7 : Responsabilité médicale en matière d’infection associée aux soins</a></p></td>
      </tr>
      <tr>
        <td><p><a href="ue8">UE 8 : Qualité et gestion des risques dans les établissements de santéUE 9 : Pédagogie, informatique et anglais médical</a></p></td>
      </tr>
      <tr class="greyboxfortable">
        <td><p><a href="ue9">UE 9 : Pédagogie, informatique et anglais médical</a></p></td>
      </tr>
      <tr>
        <td><p><a href="memoires">Mémoires</a></p></td>
      </tr>
    </table>
    <form class="login-page" action="signout" method="post">
      @csrf
      <p>Change your password ? <a href="formpassword">It's here !</a></p>
      @include('shared.message')
      <input value="disconect" type="submit">
    </form>
@endsection
