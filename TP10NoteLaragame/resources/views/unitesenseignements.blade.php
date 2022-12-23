@extends('layout.app')

@section('title-page',"Unités d'enseignements")

@section('breadcrum')
  @parent
    <a href="home">Accueil</a> / <a class="actualBreadcrum" href="unitesenseignements">Unités d'enseignements</a>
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
          <a href="unitesenseignements" class="actual-page">Unités d'enseignements</a>
          <a href="enseignants">Equipe enseignante</a>
        </div>  
      </div>
    <a href="admin/welcome">Cours et annales</a>
    <a href="contact">Contact</a>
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



    <h4>Descriptif des différentes Unités d’Enseignement</h4>
    <p><i>Une séance d’introduction est organisée en début d’UE 1 (3h)</i></p>

    <h5>Unité d’enseignement 1 : Microbiologie des infections associées aux soins</h5>
    <p>Semestre : 1</p>
    <p>Crédits : 3</p>
    <h6>Responsable de l’UE :</h6>
    <p>Dr Céline MENARD</p>
    <p>Praticien hospitalier, pharmacien biologiste hygiéniste</p>
    <p>Laboratoire de Microbiologie Environnementale</p>
    <p>Hôpitaux Universitaires de Strasbourg</p>
    <p>Tél. : 03.69.55.14.29</p>
    <p><u><a href="mailto:celine.menard@chru-strasbourg.fr">celine.menard@chru-strasbourg.fr</a></u></p>
    <h6>Objectifs pédagogiques de l’UE :</h6>
    <ul>
      <li>Connaître l’écologie microbienne des principaux micro-organismes responsables d’infections associées aux soins.</li>
      <li>Comprendre la genèse des infections associées aux soins.</li>
    </ul>
    <h6>Contenu :</h6>
    <p>Infectiologie – relations hôte/pathogène – microbiologie – prélèvements – bactéries multi-résistantes aux antibiotiques – mycobactéries – parasitologie orientée vers les IAS – virologie orientée vers les IAS – Antibiologie</p>
    <h6>Modalités pédagogiques :</h6>
    <p>15h de cours, 3h de TD, visite d’un laboratoire.</p>
    <p>Epreuve rédactionnelle le lundi matin de l’UE3.</p>

    <h5>Unité d’enseignement 2 : Infections associées aux soins : définitions, épidémiologie, facteurs de risque</h5>
    <p>Semestre : 1</p>
    <p>Crédits : 3</p>
    <h6>Responsable de l’UE :</h6>
    <p>Dr Céline HERNANDEZ</p>
    <p>Praticien hospitalier, médecin biologiste hygiéniste</p>
    <p>Equipe Opérationnelle d’Hygiène</p>
    <p>Hôpitaux Universitaires de Strasbourg</p>
    <p>Tél. : 03.69.55.15.11</p>
    <p><u><a href="mailto:celine.hernandez@chru-strasbourg.fr">celine.hernandez@chru-strasbourg.fr</a></u></p>
    <h6>Objectif pédagogique de l’UE :</h6>
    <ul>
      <li>Connaître et comprendre la genèse des infections associées aux soins.</li>
      <li>Savoir proposer un plan de lutte contre l’émergence et la diffusion de BMR en milieu hospitalier.</li>
    </ul>
    <h6>Contenu :</h6>
    <p>Définitions – organisation française de la lutte contre les IAS – surveillance des infections – plan de lutte contre les BMR.</p>
    <h6>Modalités pédagogiques :</h6>
    <p>2h de cours et 4h30 de TD.</p>
    <p>Epreuve rédactionnelle le lundi matin de l’UE3.</p>
    <p><b><u>ATTENTION :</u> prérequis :</b></p>
    <ul>
      <li>Surveiller, Prévenir. SF2H 2010</li>
      <li>Rapport HCSP PROPIN 2009-2013</li>
    </ul>

    <h5>Unité d’enseignement 3 : Audit clinique ciblé et épidémiologie appliquée à la lutte contre les IAS</h5>
    <p>Semestre : 1</p>
    <p>Crédits : 3</p>
    <h6>Responsable de l’UE :</h6>
    <p>Dr Jacinthe FOEGLE</p>
    <p>Praticien hospitalier, médecin épidémiologiste hygiéniste</p>
    <p>Equipe Opérationnelle d’Hygiène</p>
    <p>Hôpitaux Universitaires de Strasbourg</p>
    <p>Tél. : 03.69.55.15.12</p>
    <p><u><a href="mailto:jacinthe.foegle@chru-strasbourg.fr">jacinthe.foegle@chru-strasbourg.fr</a></u></p>
    <h6>Objectif pédagogique de l’UE :</h6>
    <ul>
      <li>Maîtriser la mise en place d’enquêtes épidémiologiques et l’exploitation des données obtenues.</li>
      <li>Savoir élaborer un audit clinique et le mettre en pratique.</li>
    </ul>
    <h6>Contenu :</h6>
    <p>Interprétation des différents type d’enquêtes – construction d’enquête – recherche bibliographique – lecture critique d’articles – Audit (théorie et mise en application)</p>
    <h6>Modalités pédagogiques :</h6>
    <p>4,5 jours de cours lors de la deuxième semaine de regroupement dont 1 journée en application sur le terrain (audit aux HUS).</p>
    <p></p>

    <h5>Unité d’enseignement 4 : Prévention des infections associées aux soins</h5>
    <p>Semestre : 1</p>
    <p>Crédits : 6</p>
    <h6>Responsable de l’UE :</h6>
    <p>Béatrice TURCAN</p>
    <p>Cadre supérieur de santé hygiéniste</p>
    <p>Equipe Opérationnelle d’Hygiène</p>
    <p>Hôpitaux Universitaires de Strasbourg</p>
    <p>Tél. : 03.69.55.15.14</p>
    <p><u><a href="mailto:beatrice.turcan@chru-strasbourg.fr">beatrice.turcan@chru-strasbourg.fr</a></u></p>
    <h6>Objectif pédagogique de l’UE :</h6>
    <ul>
      <li>Maîtriser les principes et les outils de prévention des infections associées aux soins.</li>
    </ul>
    <h6>Contenu :</h6>
    <p>Hygiène des mains – tenue – équipements de protection individuelle – infections du site opératoire – architecture et circuits du bloc opératoire – antiseptiques – linge – déchets – précautions standard – précautions complémentaires – infections nosocomiales en pédiatrie – soins corporels – infections nosocomiales en maternité – surveillances des infections acquises en réanimation – infections liées aux cathéters – infections urinaires – hémodialyse – pneumopathies acquises sous ventilateurs – personnes âgées – escarres – EHPAD – gale – onco-hématologie – alimentation stérile – épidémie – nettoyage des surfaces – kinésithérapie – imagerie – chirurgie dentaire</p>
    <h6>Modalités pédagogiques :</h6>
    <p>11 jours de cours répartis sur 3 semaines de regroupement.</p>
    <p>Epreuve rédactionnelle le lundi matin de l’UE5 et devoir à rédiger à domicile.</p>

    <h5>Unité d’enseignement 5 : Gestion des dispositifs médicaux et des locaux hospitaliers</h5>
    <p>Semestre : 1</p>
    <p>Crédits : 3</p>
    <h6>Responsable de l’UE :</h6>
    <p>Dr Julie SCHOLLER</p>
    <p>Praticien hospitalier, pharmacien responsable de l’unité de stérilisation</p>
    <p>Pharmacie – Stérilisation</p>
    <p>Hôpitaux Universitaires de Strasbourg</p>
    <p>Tél. : 03.69.55.11.49</p>
    <p><u><a href="mailto:julie.scholler@chru-strasbourg.fr">julie.scholler@chru-strasbourg.fr </a></u></p>
    <h6>Objectif pédagogique de l’UE :</h6>
    <ul>
      <li>Maîtriser la gestion des dispositifs médicaux et l’entretien des locaux.</li>
      <li>Maîtriser les principes et les outils de prévention des infections associées aux soins.</li>
    </ul>
    <h6>Contenu :</h6>
    <p>Eaux en établissement de santé – risque légionelles – prévention aspergillaire – prélèvements microbiologiques – air – produits détergents ou désinfectants – normalisation – directive Reach – ATNC – traitement des dispositifs médicaux – traitement des endoscopes – stérilisation</p>
    <h6>Modalités pédagogiques :</h6>
    <p>4,5 jours de cours lors de la cinquième semaine de regroupement.</p>
    <p>Epreuve rédactionnelle le lundi matin de l’UE8.</p>

    <h5>Unité d’enseignement 6 : Communication et management de projets</h5>
    <p>Semestre : 2</p>
    <p>Crédits : 3</p>
    <p>Responsable de l’UE :</p>
    <p>Mme Martine KAJOCH</p>
    <p><u><a href="mailto:mkajoch@yahoo.fr">mkajoch@yahoo.fr</a></u></p>
    <h6>Objectif pédagogique de l’UE :</h6>
    <ul>
      <li>Acquérir une stratégie de communication professionnelle, maîtriser des outils de communication permettant d’améliorer l’impact du message transmis.</li>
      <li>Acquérir une stratégie professionnelle de gestion de projet et savoir en assurer le management.</li>
    </ul>
    <h6>Contenu :</h6>
    <p>Communication verbale et non verbale – Théorie – Outils – Perception, interprétation et décodage.<br>
    Théorie du projet – Etapes – Management – Outils de mise en œuvre – Etude de cas.</p>
    <h6>Modalités pédagogiques :</h6>
    <p>4,5 jours de cours lors de la semaine de regroupement.</p>
    <p>Epreuve rédactionnelle de validation de l’UE6 en fin de module</p>

    <h6>Unité d’enseignement 7 : Responsabilité médicale en matière d’infection associée aux soins</h6>
    <p>Semestre : 2</p>
    <p>Crédits : 6</p>
    <h6>Responsable de l’UE :</h6>
    <p>Pr Dominique d’Ambra</p>
    <p>Professeur des Universités</p>
    <p>Faculté de droit, de sciences politiques et de gestion</p>
    <p>Avocat à la Cour d’appel de Colmar</p>
    <p>Tél. : 03.89.41.25.22</p>
    <p><u><a href="mailto:dominique.dambra@unistra.fr">dominique.dambra@unistra.fr</a></u></p>
    <h6>Objectif pédagogique de l’UE :</h6>
    <ul>
      <li>Connaître les règles de la responsabilité professionnelle en matière d’infections associées aux soins et les recours à l’encontre des professionnels et de l’administration.</li>
    </ul>
    <h6>Contenu :</h6>
    <p>Présentation de l’appareil judiciaire français et des régles générales régissant la responsabilité. Exposé des régles de droit relatives à la protection des personnes en matière de santé (droits de la personne, prévention, réparation des conséquences des risques, sanctions)</p>
    <p><b>Modalités pédagogiques :</b></p>
    <p>5 jours de cours lors de la septième semaine de regroupement.</p>
    <p>Epreuve rédactionnelle sous forme de «&nbsp;devoir à la maison&nbsp;» .</p>

    <h5>Unité d’enseignement 8 : Qualité et gestion des risques dans les établissements de santé</h5>
    <p>Semestre : 2</p>
    <p>Crédits : 6</p>
    <h6>Responsables de l’UE :</h6>
    <p>Dr Michèle WOLF</p>
    <p>Maître de Conférences des Universités – Praticien hospitalier, pharmacologie<br>
    Directeur</p>
    <p>DRUACQ</p>
    <p>Hôpitaux Universitaires de Strasbourg</p>
    <p>Tél. : 03.88.11.68.80</p>
    <p><u><a href="mailto:michele.wolf@chru-strasbourg.fr">michele.wolf@chru-strasbourg.fr</a></u></p>
    <h6>Objectif pédagogique de l’UE :</h6>
    <ul>
      <li>Maîtriser les principaux outils de management et de gestion des risques dans les établissements de santé.</li>
      <li>Maîtriser les procédures de management de la qualité et de gestion documentaire.</li>
    </ul>
    <h6>Contenu :</h6>
    <p>Qualité, principes de la gestion des risques, événements indésirables, méthodes utilisées en établissements de santé (ALARM, REMED, APR, GGR, AMDEC, CREX, …).</p>
    <h6>Modalités pédagogiques :</h6>
    <p>6,5 jours de cours répartis en 2 semaines de regroupement.</p>
    <p>Epreuve rédactionnelle en début de l’UE7 ou en fin d’enseignement.</p>

    <h5>Unité d’enseignement 9 : Pédagogie, informatique et anglais médical</h5>
    <p>Semestre : 2</p>
    <p>Crédits : 3</p>
    <h6>Responsable de l’UE :</h6>
    <p>Béatrice TURCAN</p>
    <p>Cadre supérieur de santé hygiéniste</p>
    <p>Equipe Opérationnelle d’Hygiène</p>
    <p>Hôpitaux Universitaires de Strasbourg</p>
    <p>Tél. : 03.69.55.15.14</p>
    <p><u><a href="mailto:beatrice.turcan@chru-strasbourg.fr">beatrice.turcan@chru-strasbourg.fr</a></u></p>
    <h6>Objectif pédagogique de l’UE :</h6>
    <p>Maîtrise élémentaire de l’outil informatique.</p>
    <p>Savoir lire un article en anglais médical.</p>
    <h6>Contenu :</h6>
    <p>Pédagogie, gestion du stress lors de la prise de parole.</p>
    <p>Anglais médical – informatique</p>
    <h6>Modalités pédagogiques :</h6>
    <p>3 jours de cours lors de la semaine de regroupement.</p>
    <p>Epreuves rédactionnelles et travail en groupe.</p>
    <p>Deux heures d’enseignement dirigé d’anglais auront lieu le mercredi de 17h15 à 19h15 de chaque semaine de regroupement (de chaque UE). L’enseignement se terminera par une séance de 7h de lecture critique d’articles médicaux en langue anglaise. L’épreuve de validation comporte des questions rédactionnelles courtes en français sur un article en anglais.</p>
    <p>Deux heures d’enseignement dirigé d’informatique auront lieu le mardi de 18h15 à 20h15 de chaque semaine de regroupement (de chaque UE). Les cours auront lieu en salle de TD informatique de la Faculté de médecine (Forum, Parking de la faculté, 4 rue Kirschleger). L’épreuve de validation est un devoir sur table en fin de module.</p>

    <h4>Projet tuteuré</h4>
    <p>Explications lors de la séance d’ouverture de la licence (1h, UE 1&amp;2). Guide du mémoire est remis aux étudiants.<br>
    Première discussion sur le choix d’un sujet et d’un directeur de mémoire (1h, UE 3)<br>
    Présentation des sujets de mémoire (présentation orale de 5 min par chaque étudiant) en début de l’UE 4c (2h30). La présentation powerpoint est à confier au responsable pédagogique.<br>
    Envoi par les étudiants au responsable pédagogique d’un plan détaillé prévisionnel du mémoire pour la fin de l’UE 5.</p>

@endsection
