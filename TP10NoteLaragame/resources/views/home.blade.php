@extends('layout.app')

@section('title-page','LP GRIAS')

@section('main-menu')
  @parent
      <li class="actual-page"><a href="home">Accueil</a></li>
      <li><a href="infospratiques">Informations pratiques</a></li>
      <li><a href="descriptiongrias">Description générale de la licence pro. GRIAS</a></li>
      <li><a href="accompagnementetudiants">Dispositif d'accompagnement des étudiants</a></li>
      <li><a href="amenagementspedagogiques">Dispositif d'aménagements pédagogiques</a></li>
      <li><a href="unitesenseignements">Unités d'enseignements</a></li>
      <li><a href="enseignants">Equipe enseignante</a></li>
      <li><a href="admin/welcome">Cours et annales</a></li>
      <li><a href="contact">Contact</a></li>
@endsection

@section('title-content','Licence professionnelle GRIAS')

@section('main-content')
  @parent
    <img class="little-logo" src="https://w31.skyoblique.fr/image/formationcontinue.png" alt="Formation Continue">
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
