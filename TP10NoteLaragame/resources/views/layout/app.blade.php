<!DOCTYPE html>
<html lang="en" dir="ltr">
  <head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="../global.css">
    <link rel="stylesheet" href="global.css">
    <title>@yield('title-page')</title>
    <script src="app.js"></script>
    <script src="../app.js"></script>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <script type="text/javascript">
      const onglets = document.querySelectorAll('.onglets');
      const contenu = document.querySelectorAll('.contenu')
      let index = 0;

      onglets.forEach(onglet => {

          onglet.addEventListener('click', () => {

              if(onglet.classList.contains('active')){
                  return;
              } else {
                  onglet.classList.add('active');
              }

              index = onglet.getAttribute('data-anim');
              console.log(index);
              
              for(i = 0; i < onglets.length; i++) {

                  if(onglets[i].getAttribute('data-anim') != index) {
                      onglets[i].classList.remove('active');
                  }

              }

              for(j = 0; j < contenu.length; j++){

                  if(contenu[j].getAttribute('data-anim') == index) {
                      contenu[j].classList.add('activeContenu');
                  } else {
                      contenu[j].classList.remove('activeContenu');
                  }
                  

              }


          })

      })
    </script>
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
		</footer>
  </body>
</html>
