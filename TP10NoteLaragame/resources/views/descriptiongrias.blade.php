@extends('layout.app')

@section('title-page','Description générale de la licence pro. GRIAS')

@section('breadcrum')
  @parent
    <a href="home">Accueil</a> / <a class="actualBreadcrum" href="descriptiongrias">Description générale de la licence pro. GRIAS</a>
@endsection

@section('main-menu')
  @parent
    <a href="home">Accueil</a>
      <div class="dropdown">
        <button class="dropbtn">La Licence Professionnelle GRIAS</button>
        <div class="dropdown-content">
          <a href="infospratiques">Informations pratiques</a>
          <a href="descriptiongrias" class="actual-page">Description générale de la licence pro. GRIAS</a>
          <a href="accompagnementetudiants">Dispositif d'accompagnement des étudiants</a>
          <a href="amenagementspedagogiques">Dispositif d'aménagements pédagogiques</a>
          <a href="unitesenseignements">Unités d'enseignements</a>
          <a href="enseignants">Equipe enseignante</a>
        </div>  
      </div>
    <a href="admin/welcome">Cours et annales</a>
    <a href="contact">Contact</a>
@endsection

@section('title-content','Description générale de la licence pro. GRIAS')

@section('main-content')
  @parent
    <h4>Objectifs pédagogiques généraux de la licence</h4>
    <p>Le détenteur de la licence GRIAS pourra exercer des fonctions d’expertise, de conseil et d’enseignement pratique dans le domaine de l’hygiène hospitalière et de la prévention des infections associées aux soins (IAS).</p>
    <p>Cette formation apportera des compétences en management de projets et en animation de groupes de travail dans les domaines touchés par la prévention des IAS. Elle permettra de mettre en œuvre les connaissances et compétences acquises pour la gestion d’épidémies hospitalières.</p>



    <h4>Conditions d’admission</h4>
    <p>Pour les <b>étudiants en médecine ou en pharmacie ou en maïeutique, en formation initiale :</b> accès de droit.</p>
    <p>Pour les <b>docteurs en médecine ou en pharmacie, les sages-femmes :</b> accès de droit.</p>
    <p>Pour les <b>cadres de santé ou infirmières spécialisées (IBODE, IADE, puéricultrices) :</b> accès de droit.</p>
    <p>Pour les <b>étudiants déjà titulaires d’une licence :</b> accès de droit si professionnels de santé en activité.</p>
    <p><b>Pour les étudiants non-titulaires d’une licence :</b></p>
    <ul>
      <li>Les étudiants doivent être titulaires d’au moins 120 crédits ECTS (niveau L2).</li>
      <li>Les crédits peuvent être acquis sur le principe de la VAE de 1985 et 2002.</li>
      <li>Les étudiants issus d’une autre filière de santé que celles énoncées précédemment, doivent être des professionnels ayant au moins trois années d’expérience professionnelle* dans le domaine de la santé et des soins.</li>
      <li>Sur dossier d’admissibilité et entretien d’admission avec le responsable du diplôme.</li>
    </ul>
    <p><b>Publics visés par cette formation :</b></p>
    <ul>
      <li>Infirmiers ayant au moins 3 années d’exercice professionnel,</li>
      <li>Infirmiers spécialisés,</li>
      <li>Manipulateurs d’électro-radiologie ayant au moins 3 années d’exercice professionnel,</li>
      <li>Masseurs-kinésithérapeutes ayant au moins 3 années d’exercice professionnel,</li>
      <li>Techniciens de laboratoire ayant au moins 3 années d’exercice professionnel,</li>
      <li>Cadres de santé,</li>
      <li>Sages-femmes,</li>
      <li>Internes de spécialité, en médecine et en pharmacie,</li>
      <li>Docteurs en médecine ou en pharmacie.</li>
    </ul>



    <h4>Poursuite des études possibles en Master</h4>
    <p>Bien que la finalité d’une licence professionnelle est l’insertion dans le milieu professionnel, les étudiants ayant obtenu la licence peuvent poursuivre leurs études par un master au sein de l’Université de Strasbourg ou ailleurs.</p>



    <h4>Principaux débouchés professionnels</h4>
    <h5>Débouchées professionnelles :</h5>
    <p>Cette licence professionnelle répond à un véritable besoin de connaissances, de perfectionnement et d’acquisition méthodologique dans le domaine de l’hygiène hospitalière et de la prévention des infections associées aux soins.</p>
    <p>Les débouchées offertes sont principalement dans la prise de fonction au sein d’une équipe opérationnelle d’hygiène d’un établissement de santé.</p>
@endsection
