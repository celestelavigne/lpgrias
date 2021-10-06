<!DOCTYPE html>
<html lang="en" dir="ltr">
  <head>
    <meta charset="utf-8">
<<<<<<< HEAD
    <link rel="shortcut icon" type="image/x-icon" href="../image/microbe.ico">
    <link rel="icon" type="image/png" href="../image/microbe.png">
=======
>>>>>>> 6edad356d7ad3ee0d030af3ac33890d3c0482dee
    <link rel="stylesheet" href="../newglobal.css">
    <title>@yield('title-page')</title>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
  </head>
  <body>
    <header role="header">

	    <div>
        <a name="top"></a>
		    <h1><a href="home">Licence professionnelle</a></h1>
      	<h2>Gestion du risque infectieux associé aux soins (GRIAS)</h2>
      </div>

      <nav role="navigation">
          <div class="main-menu">
            <ul>
              @section('main-menu')
              @show
            </ul>
          </div>
       </nav>
    </header>

    <main>
      <div class="title">
		    <h3>@yield('title-content')</h3>
      </div>

      @section('main-content')
      @show

      <a href="#top"><img class="toparrow" src="https://w31.skyoblique.fr/image/toparrow.png" alt="Back to top arrow"></a>
    </main>

    <footer>
			<p>Service de Formation Continue - 21, rue du Maréchal Lefebvre - 67100 Strasbourg - Fax : 03 68 85 49 29</p>
      <p>Copyright © 2021 Céleste Lavigne</p>
		</footer>
  </body>
</html>
