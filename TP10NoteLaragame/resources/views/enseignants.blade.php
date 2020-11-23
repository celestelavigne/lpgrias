@extends('layout.app')

@section('title',"Equipe enseignante")

@section('main-menu')
  @parent
      <li><a href="home">Accueil</a></li>
      <li><a href="infospratiques">Informations pratiques</a></li>
      <li><a href="descriptiongrias">Description générale de la licence pro. GRIAS</a></li>
      <li><a href="accompagnementetudiants">Dispositif d'accompagnement des étudiants</a></li>
      <li><a href="amenagementspedagogiques">Dispositif d'aménagements pédagogiques</a></li>
      <li><a href="unitesenseignements">Unités d'enseignements</a></li>
      <li class="actual-page"><a href="enseignants">Equipe enseignante</a></li>
      <li><a href="admin/welcome">Cours et annales</a></li>
      <li><a href="contact">Contact</a></li>
@endsection

@section('title-content',"Equipe enseignante")

@section('main-content')
  @parent
    <table class="greyboxfortable">
        <tr>
          <td style="width: 50%;">
            <p>Pr D’Ambra (PU, Droit, Strasbourg)</p>
            <p>Pr Christmann (Service des Maladies infectieuses et tropicales, HUS)</p>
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
            <p>Dr Wolf (MCU-PH, DQCRRU, HUS)</p>
          </td>
          <td style="width: 50%;">
            <p>Mme Antonczak (IDE, EOH, HUS)</p>
            <p>M. Bailleul (Professeur d’informatique)</p>
            <p>Mme Bouton (MCU, Droit, Strasbourg)</p>
            <p>Mme Bettinger (CS, ARLIN Alsace)</p>
            <p>Mme Jakob (CS, Somatothérapie, HUS)</p>
            <p>Mme Kajoch (Consultante, Strasbourg)</p>
            <p>Mme Kraeber (IBODE, EOH, HUS)</p>
            <p>Mme Martin (IDE, EOH, HUS)</p>
            <p>Mme Quinard (Professeur d’anglais)</p>
            <p>Mme Souvay (IDE, HUS)</p>
            <p>Mme Ternes (IDE, HUS)</p>
            <p>Mme Turcan (CSS, EOH, HUS)</p>
          </td>
        </tr>
    </table>
@endsection
