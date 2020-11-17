@extends('layout.app')

@section('title',"Unités d'enseignements")

@section('main-menu')
  @parent
      <li><a href="home">Accueil</a></li>
      <li><a href="infospratiques">Informations pratiques</a></li>
      <li><a href="descriptiongrias">Description générale de la licence pro. GRIAS</a></li>
      <li><a href="accompagnementetudiants">Dispositif d'accompagnement des étudiants</a></li>
      <li><a href="amenagementspedagogiques">Dispositif d'aménagements pédagogiques</a></li>
      <li class="actual-page"><a href="unitesenseignements">Unités d'enseignements</a></li>
      <li><a href="signin">Equipe enseignante</a></li>
      <li><a href="signin">Cours et annales</a></li>
      <li><a href="signup">Contact</a></li>
@endsection

@section('title-content',"Unités d'enseignements")

@section('main-content')
  @parent
    <h4>Tableau récapitulatif des Unités d’Enseignement (UE)</h4>
    <table>
      <tr class="greyboxfortable">
        <td><p><b>UE</b></p></td>
        <td><p><b>Libellé</b></p></td>
        <td><p><b>Date</b></p></td>
        <td><p><b>Crédits ECTS</b></p></td>
        <td><p><b>Responsable de l'UE</b></p></td>
      </tr>
      <tr>
        <td><p>1</p></td>
        <td><p>Microbiologie des infections associées aux soins</p></td>
        <td rowspan="2"><p>Septembre</p></td>
        <td><p>3</p></td>
        <td><p>Dr Ménard</p></td>
      </tr>
      <tr class="greyboxfortable">
        <td><p>2</p></td>
        <td><p>Infections associées aux soins : définitions, épidémiologie et facteurs de risque</p></td>
        <td><p>3</p></td>
        <td><p>Dr Hernandez</p></td>
      </tr>
      <tr>
        <td><p>3</p></td>
        <td><p>Audit clinique ciblé et épidémiologie appliquée à la lutte contre les infections associées aux soins</p></td>
        <td><p>Octobre</p></td>
        <td><p>3</p></td>
        <td><p>Dr Foeglé</p></td>
      </tr>
      <tr class="greyboxfortable">
        <td><p>4a</p></td>
        <td><p>Prévention des infections associées aux soins</p></td>
        <td><p>Novembre</p></td>
        <td rowspan="3"><p>6</p></td>
        <td rowspan="3"><p>Mme Turcan</p></td>
      </tr>
      <tr>
        <td><p>4b</p></td>
        <td><p>Prévention des infections associées aux soins</p></td>
        <td><p>Janvier</p></td>
      </tr>
      <tr class="greyboxfortable">
        <td><p>4c</p></td>
        <td><p>Prévention des infections associées aux soins</p></td>
        <td><p>Janvier</p></td>
      </tr>
      <tr>
        <td><p>5</p></td>
        <td><p>Prévention des infections associées aux soinsGestion des dispositifs médicaux et des locaux hospitaliers</p></td>
        <td><p>Février</p></td>
        <td><p>3</p></td>
        <td><p>Dr Scholler J.</p></td>
      </tr>
      <tr class="greyboxfortable">
        <td><p>6</p></td>
        <td><p>Communication et management de projets</p></td>
        <td><p>Mars</p></td>
        <td><p>3</p></td>
        <td><p>Mme Kajoch</p></td>
      </tr>
      <tr>
        <td><p>7</p></td>
        <td><p>Responsabilité médicale en matière d’infections associées aux soins</p></td>
        <td><p>Juin</p></td>
        <td><p>6</p></td>
        <td><p>Pr D'Ambra</p></td>
      </tr>
      <tr class="greyboxfortable">
        <td><p>8</p></td>
        <td><p>Qualité et gestion des risques</p></td>
        <td><p>Avril/Mai</p></td>
        <td><p>6</p></td>
        <td><p>Dr Wolf</p></td>
      </tr>
      <tr>
        <td><p>9</p></td>
        <td><p>Pédagogie, informatique et anglais médical</p></td>
        <td><p>Mai</p></td>
        <td><p>3</p></td>
        <td><p>Mme Turcan</p></td>
      </tr>
      <tr class="greyboxfortable">
        <td colspan="2"><p>Projet tuteuré</p></td>
        <td><p>Travail personnel</p></td>
        <td><p>6</p></td>
        <td><p>Dr Lavigne</p></td>
      </tr>
      <tr>
        <td colspan="2"><p>Stage d’insertion professionnelle en EOH</p></td>
        <td><p>12 semaines</p></td>
        <td><p>18</p></td>
        <td><p>Dr Lavigne</p></td>
      </tr>
    </table>

@endsection
