<!DOCTYPE html>
<html lang="en" dir="ltr">
  <head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="../global.css">
    <link rel="stylesheet" href="global.css">
    <title>@yield('titre')</title>
  </head>
  <body>
    <header role="header">

	    <div class="title">
		    <h1><a href="home">Licence professionnelle</a></h1>
      	<h2>Gestion du risque infectieux associé aux soins (GRIAS)</h2>
      </div>

      <nav role="navigation">
        <div>

          <div>
            <ul>
              @section('main-menu')
              @show
            </ul>
          </div>

         </div>
       </nav>
    </header>

    <main>
      @section('main-content')
      @show
      @include('shared.message')
    </main>

    <footer>
			<p>Service de Formation Continue - 21, rue du Maréchal Lefebvre - 67100 Strasbourg - Fax : 03 68 85 49 29</p>
		</footer>
  </body>
</html>
