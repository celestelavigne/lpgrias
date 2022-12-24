<!DOCTYPE html>
<html lang="en" dir="ltr">
  <head>
    <meta charset="utf-8">
    <link rel="shortcut icon" type="image/x-icon" href="../image/microbe.ico">
    <link rel="icon" type="image/png" href="../image/microbe.png">
    <link rel="stylesheet" href="../global15.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.form/4.2.2/jquery.form.js"></script>
    <title>@yield('title-page')</title>
  </head>
  <body>
    <header role="header">

      <div class="topTitlePage" style="background-image: url(../image/bgvirusvert.jpg);">
        <div>
            <h1><a class="topTitlePageA" href="../home">Licence professionnelle</a></h1>
            <h2>Gestion du risque infectieux associé aux soins (GRIAS)</h2>
        </div>
        <p>
          <a href="../home">Accueil</a> / 
          @section('breadcrum')
          @show
        </p>
      </div>

      <nav role="navigation">
        <div class="navbar">
          <div>
            <a href="../home">Accueil</a>
              <div class="dropdown">
                <button class="dropbtn">La Licence Professionnelle GRIAS</button>
                <div class="dropdown-content">
                  <a href="../infospratiques">Informations pratiques</a>
                  <a href="../descriptiongrias">Description générale de la licence pro. GRIAS</a>
                  <a href="../accompagnementetudiants">Dispositif d'accompagnement des étudiants</a>
                  <a href="../amenagementspedagogiques">Dispositif d'aménagements pédagogiques</a>
                  <a href="../unitesenseignements">Unités d'enseignements</a>
                  <a href="../enseignants">Equipe enseignante</a>
                </div>  
              </div>
            <a href="welcome" class="actual-page">Cours et annales</a>
            <a href="../contact">Contact</a>
          </div>
          <div class="dropdown">
            <button class="dropbtn" style="padding: 6px; margin: 0px;">
              <img src="../image/icoMenu.png" style="width: 32px; height: 32px">
            </button>
            <div class="dropdown-content">
              <form action="signout" method="post">
                @csrf
                <label><input value="Déconnexion" type="submit"></label>
              </form>
              <?php if(session('role') === 'admin') : ?>
                <a href="../descriptiongrias">Gestion des utilisateurs</a>
              <?php endif; ?>
            </div>  
          </div>
        </div>
      </nav>
    </header>

    <main>
      <div>

          @section('back')
          @show

      </div>
      <div class="title">
		    <h3>@yield('title-content')</h3>
      </div>

      @section('main-content')
      @show
    </main>

    <footer>
      <div class="footerMenus">
        <div>
          <a href="../home" class="footerLogo">LP GRIAS</a>
          <div class="footerIconAligment">
            <p><a class="footerContacter" href="../contact">Nous contacter</a></p>
          </div>
        </div>
        <div>
          <h8>Service de Formation Continue</h8>
          <div class="footerIconAligment">
            <img class="footerIcon" src="../image/icoLocation.png" alt="Icon Location">
            <p style="text-align: left;">21 rue du Maréchal Lefebvre<br>67100 Strasbourg</p>
          </div>
          <div class="footerIconAligment">
            <img class="footerIcon" src="../image/icoFax.png" alt="Icon Fax">
            <p>03 68 85 49 29</p>
          </div>  
        </div>
      </div>
      <p>
        <a style="color: white;" href="../plandusite">Plan du site</a> | 
        <a style="color: white;" href="../mentionslegales">Mentions légales</a> | 
        Copyright © 2022 Céleste Lavigne
      </p>
		</footer>

    @yield('footer-scripts')
    @include('scripts.dateScript')
  </body>
</html>
