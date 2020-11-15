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
	  
      <nav class="menu" role="navigation">
        <div class="inner">

          <div class="m-left">
			
          </div>

          <div class="m-right">
             <a href="signin" class="m-link">Accueil</a>
             <a href="signin" class="m-link">Se Connecter</a>
             <a href="signup" class="m-link">S'inscrire</a>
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
