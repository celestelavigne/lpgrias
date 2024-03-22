<!DOCTYPE html>
<html lang="en" dir="ltr">
  <head>
    <meta charset="utf-8">
    <link rel="shortcut icon" type="image/x-icon" href="../image/microbe.ico">
    <link rel="icon" type="image/png" href="../image/microbe.png">
    <link rel="stylesheet" href="../global3.css">
    <title>@yield('title-page')</title>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
  </head>
  <body>
    <header role="header">

      <div class="topTitlePage" style="background-image: url(../image/bgvirus.jpg);">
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
          <div>
            @section('main-menu')
            @show
          </div>
        </div>
      </nav>
    </header>

    <main>
      <div class="title">
		    <h3>@yield('title-content')</h3>
      </div>

      @section('main-content')
      @show
    </main>

    <footer>
      <div class="footerMenus">
        <div>
          <a href="home" class="footerLogo">LP GRIAS</a>
          <div class="footerIconAligment">
            <p><a class="footerContacter" href="contact">Nous contacter</a></p>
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
        <a style="color: white;" href="plandusite">Plan du site</a> | 
        <a style="color: white;" href="mentionslegales">Mentions légales</a> | 
        Copyright © <span class="spanDate"></span> Céleste Lavigne
      </p>
		</footer>
    
    @include('scripts.dateScript')
  </body>
</html>
