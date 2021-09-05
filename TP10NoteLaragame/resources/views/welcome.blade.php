@extends('layout.connectedapp')

@section('title-page','Cours et annales')

@section('back')
  @parent
    <div class="backbox">
      <form action="signout" method="post">
        @csrf
        <label><img class="leftarrow" src="https://w31.skyoblique.fr/image/leftarrow.png" alt="Back arrow"><input value="Déconnexion" type="submit"></label>
      </form>
    </div>
@endsection

@section('title-content','Cours et Annales')

@section('main-content')
  @parent
  <script type="text/javascript" language="javascript">
      const onglets = document.querySelectorAll('.onglets');
      const contenu = document.querySelectorAll('.contenu')
      let index = 0;

      console.log('executing js script of celeste here..');

      onglets.forEach(onglet => {

        console.log('executing forEach..');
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
    <div class="container">

        <div class="container-onglets">
          <div class="onglets active" data-anim="1">Destination</div>
          <div class="onglets" data-anim="2">Voyages</div>
          <div class="onglets" data-anim="3">Tarifs</div>
        </div>
        <div class="contenu activeContenu" data-anim="1">
            <h3>Lorem ipsum dolor sit amet. 1</h3>
            <hr>
            <p>vrneavfvbfbvfeh ove aoiroiea jnrvoe aiovre n ranoiv noan ova nrvn an eraior
              vnreonaoi ro aro oivrn eo ovr enaoinvr ean viore anovr ea n rad2deg virea vrneavfvbfbvfeh 
                jreap jprveapreap nvprnepin prea pr aenvrea pv nren nvrepain pr nap var
                p rea pvrneanivon mnvifrena vnfomnevnroea novinreioa virenaoi.
            </p>
          </div>

          <div class="contenu activeContenu" data-anim="2">
            <h3>Lorem ipsum dolor sit amet. 2</h3>
            <hr>
            <p>vrneavfvbfbvfeh ove aoiroiea jnrvoe aiovre n ranoiv noan ova nrvn an eraior
              vnreonaoi ro aro oivrn eo ovr enaoinvr ean viore anovr ea n rad2deg virea vrneavfvbfbvfeh 
                jreap jprveapreap nvprnepin prea pr aenvrea pv nren nvrepain pr nap var
                p rea pvrneanivon mnvifrena vnfomnevnroea novinreioa virenaoi.
            </p>
          </div>

          <div class="contenu activeContenu" data-anim="3">
            <h3>Lorem ipsum dolor sit amet. 3</h3>
            <hr>
            <p>vrneavfvbfbvfeh ove aoiroiea jnrvoe aiovre n ranoiv noan ova nrvn an eraior
              vnreonaoi ro aro oivrn eo ovr enaoinvr ean viore anovr ea n rad2deg virea vrneavfvbfbvfeh 
                jreap jprveapreap nvprnepin prea pr aenvrea pv nren nvrepain pr nap var
                p rea pvrneanivon mnvifrena vnfomnevnroea novinreioa virenaoi.
            </p>
          </div>
        </div>
    </div>

    <table class="center">
      <tr class="greyboxfortable">
        <td><p><a href="ue1" class="link">UE 1 : Microbiologie des infections associées aux soins</a></p></td>
      </tr>
      <tr>
        <td><p><a href="ue2" class="link">UE 2 : Infections associées aux soins : définitions, épidémiologie, facteurs de risque</a></p></td>
      </tr>
      <tr class="greyboxfortable">
        <td><p><a href="ue3" class="link">UE 3 : Audit clinique ciblé et épidémiologie appliquée à la lutte contre les IAS</a></p></td>
      </tr>
      <tr>
        <td><p><a href="ue4" class="link">UE 4 : Prévention des infections associées aux soins</a></p></td>
      </tr>
      <tr class="greyboxfortable">
        <td><p><a href="ue5" class="link">UE 5 : Gestion des dispositifs médicaux et des locaux hospitaliers</a></p></td>
      </tr>
      <tr>
        <td><p><a href="ue6" class="link">UE 6 : Communication et management de projets</a></p></td>
      </tr>
      <tr class="greyboxfortable">
        <td><p><a href="ue7" class="link" class="link">UE 7 : Responsabilité médicale en matière d’infection associée aux soins</a></p></td>
      </tr>
      <tr>
        <td><p><a href="ue8" class="link">UE 8 : Qualité et gestion des risques dans les établissements de santé</a></p></td>
      </tr>
      <tr class="greyboxfortable">
        <td><p><a href="ue9" class="link">UE 9 : Pédagogie, informatique et anglais médical</a></p></td>
      </tr>
      <tr>
        <td><p><a href="memoires" class="link">Mémoires</a></p></td>
      </tr>
    </table>
    <?php if(session()->has('admin')) : ?>
      <h4>Ajouter un cours ou un annale</h4>
      <div class="fileinput">
        <form enctype="multipart/form-data" action="addfile" method="post">
          @csrf
        </br><label><b>Catégorie *</b></label></br>
            <input type="radio" id="cours" name="type" value="cours">
            <label for="cours">Cours</label></br>
            <input type="radio" id="annales" name="type" value="annales">
            <label for="annales">Annales</label></br></br>
            <label><b>Unité d'enseignement *</b></label></br>
            <select name="ues" id="ue-select">
                <option value="">-- Aucune UE sélectionnée --</option>
                <option value="ue1">UE 1</option>
                <option value="ue2">UE 2</option>
                <option value="ue3">UE 3</option>
                <option value="ue4">UE 4</option>
                <option value="ue5">UE 5</option>
                <option value="ue6">UE 6</option>
                <option value="ue7">UE 7</option>
                <option value="ue8">UE 8</option>
                <option value="ue9">UE 9</option>
            </select></br></br>
            <label><b>Fichier *</b></label></br>
            <input class="custom-file-input" type="file" name="fichier"/></br></br>
            <label><b>Ou cours vidéo *</b></label></br>
            <input type="text" name="videoname" placeholder="Nom de la vidéo"></br>
            <input type="text" name="video" placeholder="Lien vers le cours video"></br>
            <p><i>* Champs obligatoire à saisir pour ajouter un cours.</i></p>
            <input class="formcontact" value="Importer" type="submit">
        </form>
      </div>


      <h4>Ajouter un mémoire</h4>
      <div class="fileinput">
        <form enctype="multipart/form-data" action="addmemoire" method="post">
          @csrf
            </br><label><b>Fichier *</b></label></br>
            <input class="custom-file-input" type="file" name="fichier"/></br>
            <p><i>* Champs obligatoire à saisir pour importer le mémoire.</i></p>
            <input class="formcontact" value="Importer" type="submit">
        </form>
      </div>


      <h4>Supprimer un fichier</h4>
      <div class="fileinput">
        <form action='deletefiles' method='post'>
        @csrf
          <ul>
            <?php
              $files = App\Files::get();
              foreach ($files as $file) : ?>
                <li>
                    <?php echo '<input type="checkbox" id="cours" name="fichiers[]" value="'.$file->id .'"><label for="cours">('.$file->ue .'/'. $file->type .') '. $file->name.'</label></br>' ?>
                </li>
            <?php endforeach; ?>
            <?php
              $videos = App\Videos::get();
              foreach ($videos as $video) : ?>
                <li>
                    <?php echo '<input type="checkbox" id="cours" name="videosfiles[]" value="'.$video->id .'"><label for="cours">('.$video->ue .'/'. $video->type .') '. $video->name.'</label></br>' ?>
                </li>
            <?php endforeach; ?>
          </ul>
          <p><i>* Cocher au moins un fichier pour pouvoir lancer une suppression.</i></p>
          <input class="formcontact" value="Supprimer" type="submit">
          @include('shared.message')
        </form>
      </div>
    <?php endif; ?>
@endsection
