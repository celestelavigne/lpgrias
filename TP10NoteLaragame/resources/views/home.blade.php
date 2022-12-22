@extends('layout.app')

@section('title-page','LP GRIAS')

@section('main-menu')
  @parent
      <a href="home" class="actual-page">Accueil</a>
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

@section('title-content','Licence professionnelle GRIAS')

@section('main-content')
  @parent
    <img class="little-logo" src="../image/formationcontinue.png" alt="Formation Continue">
    <p>Le service d’Hygiène hospitalière et de Médecine préventive des Hôpitaux Universitaires de Strasbourg
       a établi depuis de longues années un partenariat avec le Service de Formation continue (SFC)
       de l’Université de Strasbourg (Université Louis Pasteur Strasbourg, avant 2009).</p>
    <p>L’enseignement de l’Hygiène hospitalière y a été développé progressivement en s’attachant à faire partager
       les derniers résultats des recherches dans le domaine, à diffuser les plus récentes recommandations des
        sociétés savantes, tout en gardant à l’esprit les réalités de terrains de nos établissements de santé.</p>
    <p>L’équipe pédagogique est variée et riche, associant des enseignants-chercheurs et des professionnels
      de santé. Les différents métiers de l’hygiène y sont représentés.</p>
    <p>Les outils pédagogiques mis à disposition par le SFC permettent la réalisation d’une prestation intéressante et confortable.</p>
    <p>L’hygiène hospitalière est en pleine mutation. Le besoin d’une formation diplômante et professionnalisante
       se fait fortement ressentir auprès des acteurs de terrain. La création de cette licence est un premier niveau de réponse à ce besoin.</p>
    <p>Au delà d’un simple diplôme d’université, ce diplôme national permettra de dépasser le niveau d’une
      initiation à la fonction de membre d’une équipe opérationnelle d’hygiène hospitalière (EOH). La
      pluridisciplinarité de l’équipe pédagogique permettra d’obtenir un niveau de compétences et de connaissances
       rendant l’intégration d’une EOH plus aisée et une autonomie plus rapide.</p>
@endsection
