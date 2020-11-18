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
        <td><p><a href="ue8" class="link">UE 8 : Qualité et gestion des risques dans les établissements de santéUE 9 : Pédagogie, informatique et anglais médical</a></p></td>
      </tr>
      <tr class="greyboxfortable">
        <td><p><a href="ue9" class="link">UE 9 : Pédagogie, informatique et anglais médical</a></p></td>
      </tr>
      <tr>
        <td><p><a href="memoires" class="link">Mémoires</a></p></td>
      </tr>
    </table>
@endsection
