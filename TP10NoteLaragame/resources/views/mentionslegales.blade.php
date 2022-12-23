@extends('layout.app')

@section('title-page','Mentions légales')

@section('breadcrum')
  @parent
    <a href="home">Accueil</a> / <a class="actualBreadcrum" href="mentionslegales">Mentions légales</a>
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
            <a href="enseignants">Equipe enseignante</a>
          </div>  
        </div>
      <a href="admin/welcome">Cours et annales</a>
      <a href="contact">Contact</a>
@endsection

@section('title-content','Mentions légales')

@section('main-content')
  @parent
    <h6>Informations Éditeurs</h6>
    <p>Ce site est édité par Céleste Lavigne, micro-entrepreneur dans le développement web et mobile.</p>
    <p>Le responsable de publication est Thierry Lavigne, MCU-PH - CHRU de Strasbourg.</p>
    <h6>Informations Hébergeur</h6>
    <h7>Infomaniak</h7>
    <ul>
        <li>SA</li>
        <li>Siège social : 25 Rue Eugène Marziano, 1227 Les Acacias (GE), Suisse</li>
        <li>Immatriculé sous le numéro CHE-103.167.648</li>
        <li>N° TVA : CHE-103.167.648</li>
    </ul>
    <h6>Droits d'auteur / Propriété intellectuelle</h6>
    <p>La présentation et chacun des éléments, y compris le nom de domaine, les marques, logos, enseignes, dessins, illustrations, photographies, textes, graphiques et autres fichiers apparaissant sur le présent site, sont protégés par les lois en vigueur sur la propriété intellectuelle, et appartiennent à l’éditeur du site ou font l'objet d'une autorisation d'utilisation.</p>
    <p>Aucun élément composant de ce site ne peut être copié, reproduit, modifié, réédité, chargé, dénaturé, transmis ou distribué de quelque manière que ce soit, sous quelque support que ce soit, de façon partielle ou intégrale, sans l'autorisation écrite et préalable de l’éditeur du site, à l'exception d'une stricte utilisation pour usage personnel, privé et non-commercial, sans modification des éléments présents sur le site.</p>
    <p>En cas d’utilisation illégale ou non autorisée du site, l’éditeur du site se réserve le droit de prendre toute mesure adéquate qu’il estime nécessaire et, le cas échéant, d’intenter toute action en justice appropriée, et/ou signaler l’infraction aux autorités judiciaires et de police.</p>
    <h6>Droit applicable</h6>
    <p style="margin-bottom: 35px;">Le présent site et ses mentions légales sont soumis au droit français.</p>
@endsection