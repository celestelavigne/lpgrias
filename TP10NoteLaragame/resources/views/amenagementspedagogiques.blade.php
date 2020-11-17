@extends('layout.app')

@section('title',"Dispositif d'aménagements pédagogiques")

@section('main-menu')
  @parent
      <li><a href="home">Accueil</a></li>
      <li><a href="infospratiques">Informations pratiques</a></li>
      <li><a href="descriptiongrias">Description générale de la licence pro. GRIAS</a></li>
      <li><a href="accompagnementetudiants">Dispositif d'accompagnement des étudiants</a></li>
      <li class="actual-page"><a href="amenagementspedagogiques">Dispositif d'aménagements pédagogiques</a></li>
      <li><a href="signup">Unités d'enseignements</a></li>
      <li><a href="signin">Equipe enseignante</a></li>
      <li><a href="signin">Cours et annales</a></li>
      <li><a href="signup">Contact</a></li>
@endsection

@section('title-content',"Dispositif d'aménagements pédagogiques")

@section('main-content')
  @parent
    <h4>La Validation des Etudes Supérieures (VES)</h4>
    <h5>Présentation générale</h5>
    <p><b>VES : Valider des études supérieures pour obtenir tout ou partie d’un diplôme universitaire (Décret n°2002-529 du 16 avril 2002)</b></p>
    <p>La VES permet à un candidat d’obtenir tout ou partie d’un diplôme par « reconnaissance » de ses études suivies en France ou à l’étranger.</p>
    <p>Sont prises en compte les études sanctionnées par un contrôle des connaissances, dans un organisme public ou privé, quelles qu’en aient été les modalités et la durée.</p>
    <p>Le dossier présenté par le candidat doit expliciter par référence au diplôme postulé, les connaissances et aptitudes que celui-ci a acquises au cours des études dont il demande la validation. Il comprend les diplômes, les certificats et toutes autres pièces (programmes détaillés) permettant au jury d’apprécier la nature et le niveau de ces études.</p>
    <p>Le jury procède à l’examen du dossier du candidat et s’entretient avec lui sur la base du dossier présenté. Par sa délibération, il détermine les connaissances et les aptitudes qu’il déclare acquises au regard des exigences requises pour obtenir le diplôme postulé et compte tenu, le cas échéant, des conditions particulières mises à l’obtention du diplôme par des dispositions législatives ou réglementaires spéciales.</p>
    <p>Le jury peut formuler des recommandations ou des conseils à l’étudiant afin de faciliter la suite de sa formation.</p>
    <p>Dans le cadre de la licence professionnelle GRIAS, la VES ne peut porter que sur les UE. Pour l’ensemble du diplôme, une demande de VAE (validation des acquis de l’expérience) est requise (voir démarche spécifique au près de l’Université de Strasbourg).</p>



    <h5>Parcours administratif</h5>
    <p>La demande de VES relève de diverses étapes. En résumé, ces étapes sont définies comme suit :</p>
    <ol>
      <li>Entretien avec le responsable du diplôme. Vérification des possibilités de recours à la VES.</li>
      <li>Inscription à la VES.</li>
      <li>Remise du dossier de demande de VES : les candidats prendront soin de se munir des attestations de formation (copie de diplôme : DU, DIU, licence, attestations de formation) et tous les autres documents utiles (programme détaillé du diplôme), traduits en langue française par un traducteur assermenté le cas échéant.</li>
      <li>Entretien avec le jury du diplôme (le jury se réunit une fois par an entre juin et novembre)</li>
      <li>Décision du jury de validation :</li>
      <ul>
        <li>Validation totale d’une ou plusieurs UE : une attestation est délivrée au candidat, il met en œuvre les prescriptions faites par le jury. L’attestation n’a de valeur que pour l’obtention de la licence pro. GRIAS et n’est valable que pour deux inscriptions à ce diplôme.</li>
        <li>Validation refusée : le candidat est invité à suivre la formation pour les UE demandées.</li>
      </ul>
    </ol>



    <h4>Un étudiant pourra être dispensé <b>totalement</b> du stage d’insertion professionnelle. Les critères de dispense totale sont :</h4>
    <ul>
      <li>Au moins 12 semaines de fonction en EOH (à temps plein),</li>
      <li>Celle-ci comprenant au moins 1 équivalent temps plein de praticien senior hygiéniste et au moins un équivalent temps plein de personnel paramédical hygiéniste,</li>
      <li>Fonction exercée il y a moins de 5 années et au plus tard dans l’année d’obtention du diplôme.</li>
    </ul>
    <p>Un étudiant pourra être dispensé <b>partiellement</b> du stage d’insertion professionnelle s’il répond aux critères listés dans le tableau ci-dessous.</p>
    <p>La demande de dispense doit être formulée au moment de l’inscription à la licence. Les dispenses sont accordées par le jury de validation de la VES.</p>
    <section class="greyboxfortable">
      <div class="table">
        <p><b>Professionnel</b></p>
      </div>
      <div class="table">
        <p><b>Critères universitaires</b></p>
      </div>
      <div class="table">
        <p><b>Critères professionnels</b></p>
      </div>
      <div class="table">
        <p><b>Durée de stage réduite à</b></p>
      </div>
    </section>
    <section class="whiteboxfortable">
      <div class="table">
        <ul>
          <li>Médecin biologiste</li>
          <li>Pharmacien biologiste</li>
        </ul>
      </div>
      <div class="table">
        <p>Spécialisation en microbiologie.</p>
      </div>
      <div class="table">
        <p>Exercice en laboratoire d’analyse médicale.</p>
      </div>
      <div class="table">
        <p><b>4 semaines</b></p>
      </div>
    </section>
    <section class="greyboxfortable">
      <div class="table">
        <ul>
          <li>Médecin</li>
        </ul>
      </div>
      <div class="table">
        <p>Spécialisé en infectiologie.</p>
      </div>
      <div class="table">
        <p>Exercice en service de soins.</p>
      </div>
      <div class="table">
        <p><b>4 semaines</b></p>
      </div>
    </section>
    <section class="whiteboxfortable">
      <div class="table">
        <ul>
          <li>Infirmière spécialisée</li>
        </ul>
      </div>
      <div class="table">
        <ul>
          <li>IBODE,</li>
          <li>IADE.</li>
        </ul>
      </div>
      <div class="table">
        <p>Au moins 3 ans d’exercice dans la spécialité.</p>
      </div>
      <div class="table">
        <p><b>4 semaines</b></p>
      </div>
    </section>
    <section class="greyboxfortable">
      <div class="table">
        <ul>
          <li>Technicien de laboratoire</li>
        </ul>
      </div>
      <div class="table">
        <p>Spécialisation en microbiologie.</p>
      </div>
      <div class="table">
        <p>Au moins 3 ans d’exercice dans la spécialité.</p>
      </div>
      <div class="table">
        <p><b>8 semaines</b></p>
      </div>
    </section>
    <section class="whiteboxfortable">
      <div class="table">
        <ul>
          <li>Professionnel de santé, correspondant en hygiène d’un service de soins.</li>
        </ul>
      </div>
      <div class="table">
        <ul>
          <li>Niveau L2.</li>
          <li>Participation à des formations non diplômante en hygiène hospitalière.</li>
        </ul>
      </div>
      <div class="table">
        <ul>
          <li>5 ans d’exercice professionnel dans le soin direct aux patients.</li>
          <li>2 ans d’ancienneté dans la fonction de correspondant en hygiène.</li>
          <li>activité documentée dans le domaine de l’hygiène hospitalière.</li>
        </ul>
      </div>
      <div class="table">
        <p><b>8 semaines</b></p>
      </div>
    </section>
@endsection
