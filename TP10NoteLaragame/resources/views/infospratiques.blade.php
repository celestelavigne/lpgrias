@extends('layout.app')

@section('title-page','Informations pratiques')

@section('breadcrum')
  @parent
    <a href="home">Accueil</a> / <a class="actualBreadcrum" href="infospratiques">Informations pratiques</a>
@endsection

@section('main-menu')
  @parent
    <a href="home">Accueil</a>
      <div class="dropdown">
        <button class="dropbtn">La Licence Professionnelle GRIAS</button>
        <div class="dropdown-content">
          <a href="infospratiques" class="actual-page">Informations pratiques</a>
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

@section('title-content','Informations pratiques')

@section('main-content')
  @parent
    <h4>Lieu de la formation</h4>
    <p>Université de Strasbourg</br>Service Formation Continue</br>
      21, rue du Maréchal Lefebvre</br>67100 Strasbourg</p>



    <h4>Renseignements et inscription</h4>
    <p><b>Mme Sylvia RUBINI</b></br>Assistante de formation</br>
      Tél. : 03 68 85 49 22</br>Sauf mercredi</p>
    <p>Fax : 03 68 85 49 29</br><u><a href="mailto:s.rubini@unistra.fr">s.rubini@unistra.fr</a></u></p>
    <p>Université de Strasbourg – Service Formation Continue</br>
      21, rue du Maréchal Lefebvre</br>67100 Strasbourg</p>
    <p>Les dates et modalités d’inscription sont affichées sur le site <u><a href="https://www.sfc.unistra.fr">sfc.unistra.fr</a></u></p>



    <h4>Dossier d'admission</h4>
    <h5>Admission</h5>
    <p>Le dossier à déposer comporte :</p>
    <ul>
      <li>une lettre de motivation,</li>
      <li>un curriculum vitae,</li>
      <li>l’attestation d’autorisation d’inscription signée par le responsable du diplôme,</li>
      <li>en cas de demande de VES, les diplômes acquis et tous les justificatifs, ou le cas échéant,
         le dossier de validation des acquis professionnels de l’Université,</li>
      <li>une attestation de prise en charge financière.</li>
    </ul>

    <h5>Démarches :</h5>
    <p>demande de dossier au SFC <u><a href="http://www.sfc.unistra.fr">(sfc.unistra.fr)</a></u></p>
    <ul>
      <li>prise de rendez vous avec le responsable du diplôme,</li>
      <li>dépôt de dossier de VES si nécessaire,</li>
      <li>dépôt du dossier complet au secrétariat du SFC,</li>
      <li>test de niveau en anglais et en informatique.</li>
    </ul>



    <h4>Moyen d’accès au SFC de l’UdS</h4>
    <p>Si vous désirez utiliser les transports en commun</p>
    <p><b>* Depuis l’aéroport :</b><p>
    <ul>
      <li>Prévoir 45 min. de trajet.</li>
      <li>Prendre la navette TER jusqu’à la gare de Strasbourg.</li>
      <li>Puis le Tram A direction « ILLKIRCH-LIXENBUHL » jusqu’à la station « LYCEE COUFFIGNAL ».</li>
    </ul>
    <p><b>* Depuis la gare :</b></p>
    <ul>
      <li>Prévoir 30 min. de trajet.</li>
      <li>Prendre le Tram A direction « ILLKIRCH-LIXENBUHL » jusqu’à la station « LYCEE COUFFIGNAL ».</li>
    </ul>
    <p><b>* Depuis le centre-ville :</b></p>
    <ul>
      <li>Prévoir 30 min. de trajet.</li>
      <li>A la station « HOMME DE FER » prendre le Tram A direction « ILLKIRCH-LIXENBUHL » jusqu’à la station « LYCEE COUFFIGNAL ».</li>
    </ul>
    <p><b>* Depuis le Campus de l’Esplanade :</b></p>
    <ul>
      <li>Prévoir 30 min. de trajet.</li>
      <li>A la station « ESPLANADE » prendre le Tram E direction « BAGGERSEE » jusqu’à la station « LYCEE COUFFIGNAL ».</li>
      <li>En sortant du tram à l’arrêt LYCEE COUFFIGNAL, la rue du Maréchal Lefebvre est à droite de l’Avenue de Colmar. Le Service Formation Continue se situe à 300 mètres, sur votre gauche (un panneau indique « Université de Strasbourg » au niveau du bâtiment).</li>
    </ul>

    <p>Si vous venez en voiture</p>
    <p><b>* Depuis l’autoroute de Paris (A 4)</b></p>
    <ul>
      <li>continuer sur l’A35, direction Strasbourg, « autres quartiers »</li>
      <li>prendre la sortie n°4 « Montagne Verte », rester sur la voie de droite pour prendre la sortie « MEINAU ». Au feu tourner à gauche direction « MEINAU – ZI Plaine des Bouchers »</li>
      <li>continuer tout droit puis serrer à droite pour suivre la direction « MEINAU – ZI Plaine des bouchers » qui vous fait tourner à droite</li>
      <li>continuer tout droit, puis prendre la 3ème à gauche (panneau « Université »), dans la rue du Maréchal Lefebvre.</li>
    </ul>
    <p><b>* Depuis l’autoroute de Mulhouse – Colmar – Sélestat ou Molsheim (A 35)</b></p>
    <ul>
      <li>prendre la sortie n°4 « Porte de Schirmeck – Elsau »</li>
      <li>suivre la direction « ZI Plaine des Bouchers » puis le panneau direction « MEINAU », tout à droite</li>
      <li>suivre encore la direction « ZI Plaine des Bouchers » à gauche</li>
      <li>continuer tout droit puis serrer à droite pour suivre la direction « MEINAU – ZI Plaine des bouchers » qui vous fait tourner à droite</li>
      <li>continuer tout droit puis prendre la 3ème à gauche (panneau « Université »), dans la rue du Maréchal Lefebvre.</li>
    </ul>
    <p>Le Service Formation Continue se trouve à 400 mètres environ sur la droite, dans le premier bâtiment rectangulaire gris beige en béton. L’entrée du bâtiment se trouve à l’arrière, au numéro 21, sur le parking qui vous est réservé.</p>



    <h4>Restauration</h4>
    <p>Au sein du SFC de l’université.</p>



    <h4>Pour toutes informations</h4>
    <section class="greybox">
      <div class="people">
        <p><b>Au niveau du SFC</b></br>Mme Sylvia RUBINI</br>Assistante de formation</br>
          Tél. : 03 68 85 49 22</br>Sauf mercredi</br>
          Fax : 03 68 85 49 29</br><u><a href="mailto:s.rubini@unistra.fr">s.rubini@unistra.fr</a></u></p>
      </div>
      <div class="people">
        <p><b>Au niveau du responsable du diplôme</b></br>Mme Noëlle HARTER</br>Secrétaire</br>
          Tél. : 03 69 55 03 10</br>Fax : 03 69 55 16 90</br>
        <u><a href="mailto:noelle.harter@chru-strasbourg.fr">noelle.harter@chru-strasbourg.fr</a></u></p>
      </div>
    </section>
    <div class="people">
      <p>Université de Strasbourg</br>Service Formation Continue</br>
        21, rue du Maréchal Lefebvre</br>67100 Strasbourg</br>
        Téléphone : (33) 3 68 85 49 20</br>Télécopie : (33) 3 68 85 49 29</br>
        Courriel : <u><a href="mailto:sfc-contact@unistra.fr">sfc-contact@unistra.fr</a></u></br>
        Site : <u><a href="https://www.sfc.unistra.fr">sfc.unistra.fr</a></u></p>
    </div>
@endsection
