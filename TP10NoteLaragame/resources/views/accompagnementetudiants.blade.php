@extends('layout.app')

@section('title','LP GRIAS')

@section('main-menu')
  @parent
      <li><a href="home">Accueil</a></li>
      <li><a href="infospratiques">Informations pratiques</a></li>
      <li><a href="descriptiongrias">Description générale de la licence pro. GRIAS</a></li>
      <li class="actual-page"><a href="accompagnementetudiants">Dispositif d'accompagnement des étudiants</a></li>
      <li><a href="signin">Dispositif d'aménagements pédagogiques</a></li>
      <li><a href="signup">Unités d'enseignements</a></li>
      <li><a href="signin">Equipe enseignante</a></li>
      <li><a href="signin">Cours et annales</a></li>
      <li><a href="signup">Contact</a></li>
@endsection

@section('title-content','Description générale de la licence pro. GRIAS')

@section('main-content')
  @parent
    <h5>Une formation professionnalisante, pour des professionnels et des étudiants en formation initiale</h5>
    <p>Le détenteur de la licence GRIAS pourra exercer des fonctions d’expertise, de conseil et d’enseignement pratique dans le domaine de l’hygiène hospitalière et de la prévention des infections associées aux soins (IAS).</p>
    <p>Cette formation apportera des compétences en management de projets et en animation de groupes de travail dans les domaines touchés par la prévention des IAS. Elle permettra de mettre en œuvre les connaissances et compétences acquises pour la gestion d’épidémies hospitalières.</p>

    <p>La finalité de la formation est l’acquisition par les participants de savoir-faire méthodologiques en hygiène hospitalière et en prévention des infections associées aux soins.

    <p> apprentissages s’appuient sur un ensemble de ressources toutes complémentaires qui ont un point commun : celui de permettre à l’étudiant de rencontrer une expertise de référence à l’Université ou dans un milieu professionnel par :

        l’appel à des enseignants chercheurs dans le domaine de la microbiologie, des maladies infectieuses, de l’immunologie, en épidémiologie et en hygiène hospitalière ;
        l’appel à des praticiens intervenants professionnels ayant une activité de recherche ou de formalisation de leur pratique ;
        la mise à disposition d’un réseau d’experts pouvant être sollicité par courrier électronique par les participants pour répondre à des problèmes pédagogiques spécifiques ;
        l’organisation de sessions de regroupement permettant des échanges entre enseignants-chercheurs, professionnels et la mise en commun d’expériences ;
        une formation minimale en informatique et en anglais,
        un apprentissage de la recherche documentaire,
        la réalisation d’un stage qualifiant au cours duquel les participants sont amenés à réaliser différents travaux sous la guidance d’intervenants diplômés,
        l’appel à un réseau d’anciens du diplôme.

    Les intervenants professionnels dans le diplôme ont la double caractéristique d’être des praticiens de la formation dans divers secteurs intervenants dans la prévention ou la lutte contre les infections associées aux soins et d’avoir eux-mêmes une expérience pratique dans le domaine.

    Des tutorats individuels et collectifs sont proposés afin d’articuler le projet de recherche.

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
