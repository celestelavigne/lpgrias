@extends('layout.app')

@section('title-page',"Dispositif d'aménagements pédagogiques")

@section('breadcrum')
  @parent
    <a href="home">Accueil</a> / <a class="actualBreadcrum" href="amenagementspedagogiques">Dispositif d'aménagements pédagogiques</a>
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
          <a href="amenagementspedagogiques" class="actual-page">Dispositif d'aménagements pédagogiques</a>
          <a href="unitesenseignements">Unités d'enseignements</a>
          <a href="enseignants">Equipe enseignante</a>
        </div>  
      </div>
    <a href="admin/welcome">Cours et annales</a>
    <a href="contact">Contact</a>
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



    <h4>Dispense de stage</h4>
    <p>Un étudiant pourra être dispensé <b>totalement</b> du stage d’insertion professionnelle. Les critères de dispense totale sont :</p>
    <ul>
      <li>Au moins 12 semaines de fonction en EOH (à temps plein),</li>
      <li>Celle-ci comprenant au moins 1 équivalent temps plein de praticien senior hygiéniste et au moins un équivalent temps plein de personnel paramédical hygiéniste,</li>
      <li>Fonction exercée il y a moins de 5 années et au plus tard dans l’année d’obtention du diplôme.</li>
    </ul>
    <p>Un étudiant pourra être dispensé <b>partiellement</b> du stage d’insertion professionnelle s’il répond aux critères listés dans le tableau ci-dessous.</p>
    <p>La demande de dispense doit être formulée au moment de l’inscription à la licence. Les dispenses sont accordées par le jury de validation de la VES.</p>
    <table>
      <tr class="greyboxfortable">
        <td><p><b>Professionnel</b></p></td>
        <td><p><b>Critères universitaires</b></p></td>
        <td><p><b>Critères professionnels</b></p></td>
        <td><p><b>Durée de stage réduite à</b></p></td>
      </tr>
      <tr>
        <td><ul>
          <li>Médecin biologiste</li>
          <li>Pharmacien biologiste</li>
        </ul></td>
        <td><p>Spécialisation en microbiologie.</p></td>
        <td><p>Exercice en laboratoire d’analyse médicale.</p></td>
        <td><p><b>4 semaines</b></p></td>
      </tr>
      <tr class="greyboxfortable">
        <td><ul>
          <li>Médecin</li>
        </ul></td>
        <td><p>Spécialisé en infectiologie.</p></td>
        <td><p>Exercice en service de soins.</p></td>
        <td><p><b>4 semaines</b></p></td>
      </tr>
      <tr>
        <td><ul>
          <li>Infirmière spécialisée</li>
        </ul></td>
        <td><ul>
          <li>IBODE,</li>
          <li>IADE.</li>
        </ul></td>
        <td><p>Au moins 3 ans d’exercice dans la spécialité.</p></td>
        <td><p><b>4 semaines</b></p></td>
      </tr>
      <tr class="greyboxfortable">
        <td><ul>
          <li>Technicien de laboratoire</li>
        </ul></td>
        <td><p>Spécialisation en microbiologie.</p></td>
        <td><p>Au moins 3 ans d’exercice dans la spécialité.</p></td>
        <td><p><b>8 semaines</b></p></td>
      </tr>
      <tr>
        <td><ul>
          <li>Professionnel de santé, correspondant en hygiène d’un service de soins.</li>
        </ul></td>
        <td><ul>
          <li>Niveau L2.</li>
          <li>Participation à des formations non diplômante en hygiène hospitalière.</li>
        </ul></td>
        <td><ul>
          <li>5 ans d’exercice professionnel dans le soin direct aux patients.</li>
          <li>2 ans d’ancienneté dans la fonction de correspondant en hygiène.</li>
          <li>activité documentée dans le domaine de l’hygiène hospitalière.</li>
        </ul></td>
        <td><p><b>8 semaines</b></p></td>
      </tr>
    </table>



    <h4>Dispense de Mémoire</h4>
    <p>Un étudiant peut être dispensé de la réalisation du mémoire s’il a réalisé un travail de recherche qui a fait l’objet de la rédaction d’un mémoire, dans le cadre d’un précédent diplôme. Le sujet du travail a dû porter sur une thématique ayant trait à la lutte contre les infections associées aux soins ou leur prévention.</p>
    <p>Le mémoire a été sanctionné par une note supérieure ou égale à la moyenne.</p>



    <h4>Dispense de cours d’anglais</h4>
    <p>Le test de niveau est obligatoire. Il est réalisé au moment de la procédure d’inscription.</p>
    <p>L’épreuve d’anglais est obligatoire, même en cas de dispense de cours. La séance de travaux dirigés de la semaine de regroupement de l’UE9 est obligatoire.</p>
    <p>L’étudiant est <b><u>dispensé des cours d’anglais</u> si</b> :</p>
    <ul>
      <li>le test de niveau est satisfaisant,</li>
      <li>si l’étudiant dispose d’une attestation de 30 heures d’enseignement d’anglais datant de moins de 5 ans.</li>
    </ul>
    <p><font color="red">La dispense de cours ne dispense ni de la séance de TD, ni de l’épreuve.</font></p>



    <h4>Dispense de cours d’informatique</h4>
    <p>Le test de niveau est obligatoire. Il est réalisé au moment de la procédure d’inscription.</p>
    <p>L’épreuve d’informatique est obligatoire, même en cas de dispense de cours.</p>
    <p>L’étudiant est <b><u>dispensé des cours d’informatique</u> si</b> :</p>
    <ul>
      <li>le test de niveau est satisfaisant,</li>
      <li>si l’étudiant dispose d’un certificat informatique et internet (C2I), niveau 1 ou plus, datant de moins de 5 ans.</li>
    </ul>

@endsection
