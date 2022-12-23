<!DOCTYPE html>
<html lang="en" dir="ltr">
  <head>
    <meta charset="utf-8">
    <link rel="shortcut icon" type="image/x-icon" href="../image/microbe.ico">
    <link rel="icon" type="image/png" href="../image/microbe.png">
    <link rel="stylesheet" href="../global3.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.form/4.2.2/jquery.form.js"></script>
    <title>@yield('title-page')</title>
  </head>
  <body>
    <header role="header">

      <div class="topTitlePage" style="background-image: url(../image/bgvirusvert.jpg);">
        <div>
            <h1><a class="topTitlePageA" href="home">Licence professionnelle</a></h1>
            <h2>Gestion du risque infectieux associé aux soins (GRIAS)</h2>
        </div>
        <p>
          @section('breadcrum')
          @show
        </p>
      </div>

      <nav role="navigation">
        <div class="navbar">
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
			<p>Service de Formation Continue - 21, rue du Maréchal Lefebvre - 67100 Strasbourg - Fax : 03 68 85 49 29</p>
      <p>Copyright © <span id="spanDate"></span> Céleste Lavigne</p>
		</footer>

    @yield('footer-scripts')
    @include('scripts.dateScript')
  </body>
</html>
