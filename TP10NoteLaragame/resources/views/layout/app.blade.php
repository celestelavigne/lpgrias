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
            @section('main-menu')
            @show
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
			<p>Service de Formation Continue - 21, rue du Maréchal Lefebvre - 67100 Strasbourg - Fax : 03 68 85 49 29</p>
      <p>Copyright © <span id="spanDate"></span> Céleste Lavigne</p>
		</footer>
    
    @include('scripts.dateScript')
  </body>
</html>
