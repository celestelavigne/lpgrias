@extends('layout.app')

@section('title-page',"Equipe enseignante")

@section('breadcrum')
  @parent
    <a href="home">Accueil</a> / <a class="actualBreadcrum" href="enseignants">Equipe enseignante</a>
@endsection

@section('main-menu')
  @parent
    <a href="home">Accueil</a>
      <div class="dropdown">
        <button class="dropbtn">La Licence Professionnelle GRIAS</button>
        <div class="dropdown-content">
          <a href="infospratiques">Informations pratiques</a>
          <a href="descriptiongrias">Description générale de la licence pro. GRIAS</a>
          <a href="accompagnementetudiants">Dispositif d'accompagnement des étudiants</a>
          <a href="amenagementspedagogiques">Dispositif d'aménagements pédagogiques</a>
          <a href="unitesenseignements">Unités d'enseignements</a>
          <a href="enseignants" class="actual-page">Equipe enseignante</a>
        </div>  
      </div>
    <a href="admin/welcome">Cours et annales</a>
    <a href="contact">Contact</a>
@endsection

@section('title-content',"Equipe enseignante")

@section('main-content')
  @parent
    <table class="greyboxfortable">
        <tr>
          <td style="width: 50%;">
            <p>Pr Musset (PU-PH, Service de médecine et Chirurgie dentaire, HUS)</p>
            <p>Dr Astruc (PH, Pédiatrie, HUS)</p>
            <p>Dr Belotti (PH, Laboratoire Hygiène, HUS)</p>
            <p>Dr Deboscker (PHU, EOH, HUS)</p>
            <p>Dr Foeglé (PH, EOH, HUS)</p>
            <p>Dr Koebel (PH, Bactériologie, HUS)</p>
            <p>Dr Lefebvre (PH, Maladies infectieuses et tropicales, HUS)</p>
            <p>Dr Solis (AHU, Virologie, HUS)</p>
            <p>Dr Hernandez (PH, EOH, HUS)</p>
            <p>Dr Lavigne (MCU-PH, EOH, HUS)</p>
            <p>Dr Ménard (PH, Laboratoire Hygiène, HUS)</p>
            <p>Dr Ennahard-Vuillemin</p>
          </td>
          <td style="width: 50%;">
            <p>Mme Antonczak (IDE, EOH, HUS)</p>
            <p>Mme Jakob (CS, Somatothérapie, HUS)</p>
            <p>Mme Kajoch (Consultante, Strasbourg)</p>
            <p>Mme Martin (IDE, EOH, HUS)</p>
            <p>Mme Souvay (IDE, HUS)</p>
            <p>Mme Ternes (IDE, HUS)</p>
            <p>Mme Turcan (CSS, EOH, HUS)</p>
            <p>M HENNINGER</p>
          </td>
        </tr>
    </table>
@endsection
