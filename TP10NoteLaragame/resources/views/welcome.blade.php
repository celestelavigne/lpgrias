@extends('layout.connectedapp')

@section('title-page','Cours et annales')

@section('breadcrum')
  @parent
    <a class="actualBreadcrum" href="welcome">
      Cours et annales
    </a>
@endsection

@section('back')
  @parent
    <div class="backbox">
      <form action="signout" method="post">
        @csrf
        <label><img class="leftarrow" src="../image/leftarrow.png" alt="Back arrow"><input value="Déconnexion" type="submit"></label>
      </form>
    </div>
@endsection

@section('title-content','Cours et Annales')

@section('main-content')
  @parent
  <?php if(session('role') === 'public') : ?>
    @include('shared.message')
  <?php else: ?>  
    <div class="center">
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
          <td><p><a href="ue7" class="link">UE 7 : Responsabilité médicale en matière d’infection associée aux soins</a></p></td>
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
    </div>
    
    <?php if(session('role') === 'professeur') : ?>
      <h4>Panneau de gestion cours, annales et mémoires</h4>
      @include('shared.message')
      <div class="container">

        <div class="container-onglets">
            <div class="onglets active" data-anim="1">Ajout cours / annale</div>
            <div class="onglets" data-anim="2">Ajout mémoire</div>
            <div class="onglets" data-anim="3">Suppression fichier</div>
        </div>

        <div class="contenu activeContenu" data-anim="1">
            <h4>Ajouter un cours ou un annale</h4>
            <hr>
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
                      <option value="" disabled selected hidden>-- Aucune UE sélectionnée --</option>
                      <option value="ue1">UE 1 : Microbiologie des infections associées aux soins</option>
                      <option value="ue2">UE 2 : Infections associées aux soins : définitions, épidémiologie, facteurs de risque</option>
                      <option value="ue3">UE 3 : Audit clinique ciblé et épidémiologie appliquée à la lutte contre les IAS</option>
                      <option value="ue4">UE 4 : Prévention des infections associées aux soins</option>
                      <option value="ue5">UE 5 : Gestion des dispositifs médicaux et des locaux hospitaliers</option>
                      <option value="ue6">UE 6 : Communication et management de projets</option>
                      <option value="ue7">UE 7 : Responsabilité médicale en matière d’infection associée aux soins</option>
                      <option value="ue8">UE 8 : Qualité et gestion des risques dans les établissements de santé</option>
                      <option value="ue9">UE 9 : Pédagogie, informatique et anglais médical</option>
                  </select></br></br>
                  <label><b>Fichier *</b></label></br>
                  <input class="custom-file-input" type="file" name="fichier"/></br></br>
                  <!--<label><b>Ou cours vidéo *</b></label></br>
                  <input type="text" name="videoname" placeholder="Nom de la vidéo"></br>
                  <input type="text" name="video" placeholder="Lien vers le cours video"></br>-->
                  <p><i>* Champs obligatoire à saisir pour ajouter un cours.</i></p></br>
                  <div class="progress">
                      <div class="bar"></div >
                      <div class="percent"></div >
                  </div>
                  </br>
                  <input class="formcontact" value="Importer" type="submit">
              </form>
            </div>
        </div>

        <div class="contenu" data-anim="2">
            <h4>Ajouter un mémoire</h4>
            <hr>
            <div class="fileinput">
              <form enctype="multipart/form-data" action="addmemoire" method="post">
                @csrf
                  </br><label><b>Fichier *</b></label></br>
                  <input class="custom-file-input" type="file" name="fichier"/></br>
                  <p><i>* Champs obligatoire à saisir pour importer le mémoire.</i></p></br>
                  <div class="progress">
                      <div class="bar"></div >
                      <div class="percent"></div >
                  </div>
                  </br>
                  <input class="formcontact" value="Importer" type="submit">
              </form>
            </div>
        </div>

        <div class="contenu" data-anim="3">
            <h4>Supprimer un fichier</h4>
            <hr>
            <div class="fileinput">
              <form action='deletefiles' method='post'>
              @csrf
                <ul>
                  <?php
                    $files = App\Files::where('poster', session('name'))->get();
                    foreach ($files as $file) : ?>
                      <li>
                          <?php echo '<input type="checkbox" id="cours" name="fichiers[]" value="'.$file->id .'"><label for="cours">('.$file->ue .'/'. $file->type .') <b>'. $file->name.'</b></label></br>' ?>
                      </li>
                  <?php endforeach; ?>
                  <?php
                    $videos = App\Videos::where('poster', session('name'))->get();
                    foreach ($videos as $video) : ?>
                      <li>
                          <?php echo '<input type="checkbox" id="cours" name="videosfiles[]" value="'.$video->id .'"><label for="cours">('.$video->ue .'/'. $video->type .') <b>'. $video->name.'</b></label></br>' ?>
                      </li>
                  <?php endforeach; ?>
                </ul>
                <p><i>* Cocher au moins un fichier pour pouvoir lancer une suppression.</i></p>
                <input class="formcontact" value="Supprimer" type="submit">
              </form>
            </div>
        </div>

      </div>
    <?php endif; ?>

    <?php if(session('role') === 'admin') : ?>
      <h4>Panneau de gestion cours, annales et mémoires</h4>
      @include('shared.message')
      <div class="container">

        <div class="container-onglets">
            <div class="ongletsfour active" data-anim="1">Ajout cours / annale</div>
            <div class="ongletsfour" data-anim="2">Ajout mémoire</div>
            <div class="ongletsfour" data-anim="3">Suppression fichier</div>
            <div class="ongletsfour" data-anim="4">Utilisateurs</div>
        </div>

        <div class="contenu activeContenu" data-anim="1">
            <h4>Ajouter un cours ou un annale</h4>
            <hr>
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
                  <option value="" disabled selected hidden>-- Aucune UE sélectionnée --</option>
                      <option value="ue1">UE 1 : Microbiologie des infections associées aux soins</option>
                      <option value="ue2">UE 2 : Infections associées aux soins : définitions, épidémiologie, facteurs de risque</option>
                      <option value="ue3">UE 3 : Audit clinique ciblé et épidémiologie appliquée à la lutte contre les IAS</option>
                      <option value="ue4">UE 4 : Prévention des infections associées aux soins</option>
                      <option value="ue5">UE 5 : Gestion des dispositifs médicaux et des locaux hospitaliers</option>
                      <option value="ue6">UE 6 : Communication et management de projets</option>
                      <option value="ue7">UE 7 : Responsabilité médicale en matière d’infection associée aux soins</option>
                      <option value="ue8">UE 8 : Qualité et gestion des risques dans les établissements de santé</option>
                      <option value="ue9">UE 9 : Pédagogie, informatique et anglais médical</option>
                  </select></br></br>
                  <label><b>Fichier *</b></label></br>
                  <input class="custom-file-input" type="file" name="fichier"/></br></br>
                  <!--<label><b>Ou cours vidéo *</b></label></br>
                  <input type="text" name="videoname" placeholder="Nom de la vidéo"></br>
                  <input type="text" name="video" placeholder="Lien vers le cours video"></br>-->
                  <p><i>* Champs obligatoire à saisir pour ajouter un cours.</i></p></br>
                  <div class="progress">
                      <div class="bar"></div >
                      <div class="percent"></div >
                  </div>
                  </br>
                  <input class="formcontact" value="Importer" type="submit">
              </form>
            </div>
        </div>

        <div class="contenu" data-anim="2">
            <h4>Ajouter un mémoire</h4>
            <hr>
            <div class="fileinput">
              <form enctype="multipart/form-data" action="addmemoire" method="post">
                @csrf
                  </br><label><b>Fichier *</b></label></br>
                  <input class="custom-file-input" type="file" name="fichier"/></br>
                  <p><i>* Champs obligatoires à saisir pour importer le mémoire.</i></p></br>
                  <div class="progress">
                      <div class="bar"></div >
                      <div class="percent"></div >
                  </div>
                  </br>
                  <input class="formcontact" value="Importer" type="submit">
              </form>
            </div>
        </div>

        <div class="contenu" data-anim="3">
            <h4>Supprimer un fichier</h4>
            <hr>
            <div class="fileinput">
              <form action='deletefiles' method='post'>
              @csrf
                <ul>
                  <?php
                    $files = App\Files::get();
                    foreach ($files as $file) : ?>
                      <li>
                          <?php echo '<input type="checkbox" id="cours" name="fichiers[]" value="'.$file->id .'"><label for="cours">('.$file->ue .'/'. $file->type .') <b>'. $file->name.'</b> posté par <i>'. $file->poster .'</i></label></br>' ?>
                      </li>
                  <?php endforeach; ?>
                  <?php
                    $videos = App\Videos::get();
                    foreach ($videos as $video) : ?>
                      <li>
                          <?php echo '<input type="checkbox" id="cours" name="videosfiles[]" value="'.$video->id .'"><label for="cours">('.$video->ue .'/'. $video->type .') <b>'. $video->name.'</b> posté par <i>'. $video->poster .'</i></label></br>' ?>
                      </li>
                  <?php endforeach; ?>
                </ul>
                <p><i>* Cocher au moins un fichier pour pouvoir lancer une suppression.</i></p>
                <input class="formcontact" value="Supprimer" type="submit">
              </form>
            </div>
        </div>

        <div class="contenu" data-anim="4">
            <h4>Gestion des utilisateurs</h4>
            <hr>
            <div class="fileinput">
              <form action='updateUserDatabase' method='post'>
              @csrf
                <ul>
                  <?php
                    $users = App\UserEloquent::whereNotIn('role', ['admin'])->get();
                    foreach ($users as $user) : ?>
                      <li>
                        <?php if($user->role === 'public') : ?>
                          <?php echo '<input type="checkbox" id="user" name="users[]" value="'.$user->name.'">
                          <label for="user"> <b>'.$user->name.'</b> <select name="roles'.$user->name.'" id="role-select">
                              <option value="" disabled selected hidden>'.$user->role.'</option>
                              <option value="public">public</option>
                              <option value="élève">élève</option>
                              <option value="professeur">professeur</option>
                              <option class="darkred" value="deleted">Supprimer l\'utilisateur</option>
                            </select>
                          </label></br>' ?>
                        <?php else: ?>  
                          <?php echo '<input type="checkbox" id="user" name="users[]" value="'.$user->name.'">
                          <label for="user"> <b>'.$user->name.'</b> <select name="roles'.$user->name.'" id="role-select">
                              <option value="" disabled selected hidden>'.$user->role.'</option>
                              <option value="public">public</option>
                              <option value="élève">élève</option>
                              <option value="professeur">professeur</option>
                              <option class="darkred" value="deleted">Supprimer l\'utilisateur</option>
                            </select>
                          </label></br>' ?>
                        <?php endif; ?>
                      </li>
                  <?php endforeach; ?>
                </ul>
                <p><i>* Cocher au moins un utilisateur pour pouvoir mettre à jour la base de données.</i></p>
                <input class="formcontact" value="Mettre à jour" type="submit">
              </form>
            </div>
        </div>

      </div>
    <?php endif; ?>
  <?php endif; ?>
@endsection

@section('footer-scripts')
 @include('scripts.script')
@endsection
