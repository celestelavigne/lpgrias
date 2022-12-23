@extends('layout.app')

@section('title-page',"Dispositif d'accompagnement des étudiants")

@section('breadcrum')
  @parent
    <a href="home">Accueil</a> / <a class="actualBreadcrum" href="accompagnementetudiants">Dispositif d'accompagnement des étudiants</a>
@endsection

@section('main-menu')
  @parent
    <a href="home">Accueil</a>
      <div class="dropdown">
        <button class="dropbtn">La Licence Professionnelle GRIAS</button>
        <div class="dropdown-content">
          <a href="infospratiques">Informations pratiques</a>
          <a href="descriptiongrias">Description générale de la licence pro. GRIAS</a>
          <a href="accompagnementetudiants" class="actual-page">Dispositif d'accompagnement des étudiants</a>
          <a href="amenagementspedagogiques">Dispositif d'aménagements pédagogiques</a>
          <a href="unitesenseignements">Unités d'enseignements</a>
          <a href="enseignants">Equipe enseignante</a>
        </div>  
      </div>
    <a href="admin/welcome">Cours et annales</a>
    <a href="contact">Contact</a>
@endsection

@section('title-content',"Dispositif d'accompagnement des étudiants")

@section('main-content')
  @parent
    <h5>Une formation professionnalisante, pour des professionnels et des étudiants en formation initiale</h5>
    <p>La finalité de la formation est l’acquisition par les participants de savoir-faire méthodologiques en hygiène hospitalière et en prévention des infections associées aux soins.</p>
    <p>Ces apprentissages s’appuient sur un ensemble de ressources toutes complémentaires qui ont un point commun : celui de permettre à l’étudiant de rencontrer une expertise de référence à l’Université ou dans un milieu professionnel par :</p>
    <ul>
      <li>l’appel à des enseignants chercheurs dans le domaine de la microbiologie, des maladies infectieuses, de l’immunologie, en épidémiologie et en hygiène hospitalière ;</li>
      <li>l’appel à des praticiens intervenants professionnels ayant une activité de recherche ou de formalisation de leur pratique ;</li>
      <li>la mise à disposition d’un réseau d’experts pouvant être sollicité par courrier électronique par les participants pour répondre à des problèmes pédagogiques spécifiques ;</li>
      <li>l’organisation de sessions de regroupement permettant des échanges entre enseignants-chercheurs, professionnels et la mise en commun d’expériences ;</li>
      <li>une formation minimale en informatique et en anglais,</li>
      <li>un apprentissage de la recherche documentaire,</li>
      <li>la réalisation d’un stage qualifiant au cours duquel les participants sont amenés à réaliser différents travaux sous la guidance d’intervenants diplômés,</li>
      <li>l’appel à un réseau d’anciens du diplôme.</li>
    </ul>
    <p>Les intervenants professionnels dans le diplôme ont la double caractéristique d’être des praticiens de la formation dans divers secteurs intervenants dans la prévention ou la lutte contre les infections associées aux soins et d’avoir eux-mêmes une expérience pratique dans le domaine.</p>
    <p>Des tutorats individuels et collectifs sont proposés afin d’articuler le projet de recherche.</p>



    <h5>Une formation basée sur l’alternance</h5>
    <p>Elle revêt tout d’abord un caractère organisationnel en facilitant la venue à l’Université de professionnels ou d’étudiants en formation initiale.</p>
    <p>Ces sessions de regroupement durent cinq jours.</p>



    <h5>Ressources pédagogiques</h5>
    <p>L'ensemble des cours et des annales sont accessibles depuis : <u><a href="https://grias.pci-strasbourg.eu/admin/welcome">Cours et Annales</a></u></p>
    <p>Cette plateforme contribue à :</p>
    <ul>
      <li>diffuser toutes les informations concernant le programme de formation, le planning des interventions et des examens. Elle permettra d’informer rapidement les étudiants sur des changements éventuels dans l’organisation des enseignements.</li>
      <li>mettre à disposition des étudiants l’ensemble des documentations de chaque UE. Les textes, les articles mis en ligne sont téléchargeables par les étudiants, constituant ainsi leur portefeuille de lecture. Chaque intervenant pourra mettre en ligne avant ou après son enseignement les supports de cours ainsi que les consignes pour l’examen de son UE.</li>
      <li>permettre aux étudiants de la licence d’être inscrits sur un forum de discussion, leur facilitant ainsi l’obtention d’informations sur les regroupements, les stages et des conseils sur leur travail de recherche.</li>
    </ul>
@endsection
