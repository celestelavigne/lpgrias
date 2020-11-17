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
    <p><i>Chaque UE se déroule sur 5 jours et peut être suivie indépendamment l’une de l’autre, comme un stage court de formation continue, et capitalisée dans le temps, 5 ans, en vue d’obtenir la licence.</i></p>
    <p>Le parcours de formation comprend 4 grandes étapes.</p>
    <ul>
      <li><b>Formation de base en hygiène hospitalière = DUPIN (18 crédits ECTS)</b></li>
    </ul>
    <p>Elle correspond aux UE 1 à 5 (175 heures d’enseignements) et correspond au diplôme universitaire de prévention des infections nosocomiales de l’Université de Strasbourg (DUPIN)</p>
    <p>Pour les candidats titulaires du DUPIN et souhaitant valider la licence, il faudra suivre les UE 6 à 9 et le stage d’insertion professionnelle.</p>
    <ul>
      <li><b>Formation complémentaire en hygiène hospitalière (18 crédits ECTS)</b></li>
    </ul>
    <p>Elle comprend les UE 6 à 9 (140 heures d’enseignements) et apporte des compétences nouvelles supplémentaires.</p>
    <p>Pour les personnes ayant déjà acquis une formation de base en hygiène hospitalière et désirant acquérir une formation plus avancée sans pour autant vouloir obtenir la licence, l’obtention des 4 UE (6 à 9) aboutit à la délivrance d’une attestation de formation complémentaire en hygiène hospitalière.</p>
    <ul>
      <li><b>Projet tuteuré (6 ECTS)</b></li>
    </ul>
    <p>Il s’agit d’un travail de recherche portant sur une thématique d’hygiène hospitalière ou de prévention des IAS. Le travail aboutira à la rédaction d’un mémoire et à sa soutenance orale.</p>
    <ul>
      <li><b>Stage d’insertion professionnelle (18 crédits ECTS)</b></li>
    </ul>
    <p>La durée de stage dans une EOH est fixée à 12 semaines.</p>
    <p>La durée du stage peut être segmentée, sans toutefois qu’une période de stage ne soit inférieure à un mois. La durée pourra être réduite selon le parcours professionnel de l’étudiant.</p>
    <ul>
      <li><b>Parcours complet de la formation</b></li>
    </ul>
    <p>Bien que chaque UE soit capitalisable pendant une durée légale de 5 ans, il n’est pas recommandé de réaliser sa formation sur une telle étendue. Le format idéal est l’année, et peut être porté à 3 ans sans trop de préjudice. Au delà l’étudiant devra veiller lui-même à la mise à jour de ses connaissances quant aux UE acquises antérieurement.</p>
@endsection
