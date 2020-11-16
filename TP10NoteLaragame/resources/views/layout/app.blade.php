<!DOCTYPE html>
<html lang="en" dir="ltr">
  <head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="../form.css">
    <link rel="stylesheet" href="form.css">
    <link rel="stylesheet" href="../global.css">
    <link rel="stylesheet" href="global.css">
    <title>@yield('titre')</title>
  </head>
  <body>
    <header role="header">

	    <div class="title">
		    <h1><a href="signin">Licence professionnelle</a></h1>
      	<h2>Gestion du risque infectieux associé aux soins (GRIAS)</h2>
      </div>

      <nav role="navigation">
        <div>

          <div>
            <ul>
    					<li><a href="signin">Accueil</a></li>
              <li><a href="signin">Informations pratiques</a></li>
              <li><a href="signup">Description générale de la licence pro. GRIAS</a></li>
              <li><a href="signin">Dispositif d'accompagnement des étudiants</a></li>
              <li><a href="signin">Dispositif d'aménagements pédagogiques</a></li>
              <li><a href="signup">Unités d'enseignements</a></li>
              <li><a href="signin">Equipe enseignante</a></li>
              <li><a href="signin">Cours et annales</a></li>
              <li><a href="signup">Contact</a></li>
            </ul>
          </div>

           <div class="m-nav-toggle">
             <span class="m-toggle-icon">
             </span>
           </div>

         </div>
       </nav>
    </header>

    <main>
      <div class="login-page">
        <div class="form">
          @section('main-content')
          @show
          @include('shared.message')
        </div>
      </div>
    </main>
  </body>
</html>
