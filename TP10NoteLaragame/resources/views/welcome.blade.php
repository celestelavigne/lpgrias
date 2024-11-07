@extends('layout.connectedapp')

@section('title-page','Cours et annales')

@section('breadcrum')
  @parent
    <a class="actualBreadcrum" href="welcome">
      Cours et annales
    </a>
@endsection

@section('title-content','Cours et Annales')

@section('main-content')
  @parent
  <?php if(session('role') === 'public') : ?>
    @include('shared.message')
  <?php elseif(session('role') === 'stagiaire') : ?>
    <p style="text-align: center;">Vous trouverez ci-dessous les liens d'accès aux différents cours, annales et mémoires de la licence pro. GRIAS :</p>  
    <div class="coursEtAnnales">
      <a href="ue4">
        <div style="background-color: #395991"></div>
        <p><b>UE 4 :</b> Prévention des infections associées aux soins</p>
      </a>
    </div>
  <?php else: ?>
    <p style="text-align: center;">Vous trouverez ci-dessous les liens d'accès aux différents cours, annales et mémoires de la licence pro. GRIAS :</p>  
    <div class="coursEtAnnales">
      <a href="ue1">
        <div style="background-color: #e04141;"></div>
        <p><b>UE 1 :</b> Microbiologie des infections associées aux soins</p>
      </a>
      <a href="ue2">
        <div style="background-color: #32a852;"></div>
        <p><b>UE 2 :</b> Infections associées aux soins : définitions, épidémiologie, facteurs de risque</p>
      </a>
      <a href="ue3">
        <div style="background-color: #7e25a1;"></div>
        <p><b>UE 3 :</b> Audit clinique ciblé et épidémiologie appliquée à la lutte contre les IAS</p>
      </a>
      <a href="ue4">
        <div style="background-color: #395991"></div>
        <p><b>UE 4 :</b> Prévention des infections associées aux soins</p>
      </a>
      <a href="ue5">
        <div style="background-color: #e6ce57;"></div>
        <p><b>UE 5 :</b> Gestion des dispositifs médicaux et des locaux hospitaliers</p>
      </a>
      <a href="ue6">
        <div style="background-color: #80342d;"></div>
        <p><b>UE 6 :</b> Communication et management de projets</p>
      </a>
      <a href="ue7">
        <div style="background-color: #0e4a1e;"></div>
        <p><b>UE 7 :</b> Responsabilité médicale en matière d’infection associée aux soins</p>
      </a>
      <a href="ue8">
        <div style="background-color: #397791;"></div>
        <p><b>UE 8 :</b> Qualité et gestion des risques dans les établissements de santé</p>
      </a>
      <a href="ue9">
        <div style="background-color: #d65d18;"></div>
        <p><b>UE 9 :</b> Pédagogie, informatique et anglais médical</p>
      </a>
      <a href="memoires">
        <div style="background-color: #636363;"></div>
        <p><b>Mémoires</b></p>
      </a>
    </div>

    <?php if(session('role') === 'professeur' || session('role') === 'admin') : ?> 
      <h4>Panneau de gestion cours, annales et mémoires</h4>
      @include('shared.message')
      <p class="warninginfo">
        ATTENTION :</br>
        Pas d'apostrophe (') ou de guillemets verticaux (") dans le nom du fichier pour son importation.</br>
        <?php if(session('role') === 'admin') : ?>Vous pouvez supprimer tous les fichiers peut importe l'auteur.<?php endif; ?>
        <?php if(session('role') === 'professeur') : ?>Vous pouvez supprimer uniquement les fichiers que <b>vous</b> avez mis en ligne.<?php endif; ?>
      </p>
      <button class="hidePannelButton">
        <img src='../image/ic_plus.png' alt='Icone' class='open-pannel-icon'>
        UE 1 : Microbiologie des infections associées aux soins 
      </button>
      <div class="pannelUe" style="display: none;">
        <button class="hidePannelButton">
          <img src='../image/ic_plus.png' alt='Icone' class='open-pannel-icon'>
          Cours 
        </button>
        <div class="pannelCoursAnnales" style="display: none;">
          <div class="pannelAdd">
            <p>Ajouter un cours :</p>
            <div class="fileinput">
              <form class="pannelAdd" enctype="multipart/form-data" action="addcoursannalememoire" method="post">
                @csrf
                  <input id="ue" name="ue" value="ue1" type="hidden">
                  <input id="type" name="type" value="cours" type="hidden">
                  <input class="custom-file-input" type="file" name="fichier">
                  <button type='submit' class='button-pannel'>
                    <img src='../image/ic_file_upload.png' alt='Icone' class='button-pannel-icon'>
                    Importer
                  </button>
                  <div class="progress">
                      <div class="bar"></div>
                      <div class="percent"></div>
                  </div>
              </form>
            </div>
          </div>
          <?php 
            if(session('role') === 'admin') {
              $files = App\Files::where('type','cours')->where('ue','ue1')->get();
            } else if(session('role') === 'professeur') {
              $files = App\Files::where('poster', session('name'))->where('type','cours')->where('ue','ue1')->get();
            }
            if(!$files->isEmpty()) : ?>
            <div class="pannelRemove">
              <p>Supprimer un/des cours :</br>
              <i>* Cocher au moins un fichier pour pouvoir lancer une suppression.</i></p>
              <div class="fileinput">
                <form action='deletefiles' method='post'>
                @csrf
                  <ul>
                    <?php
                      foreach ($files as $file) : ?>
                        <li>
                            <?php echo '<input type="checkbox" id="cours" name="fichiers[]" value="'.$file->id .'"><label for="cours"><b>'. $file->name.'</b> posté par <i>'. $file->poster .'</i></label></br>' ?>
                        </li>
                    <?php endforeach; ?>
                  </ul>
                  <button type='submit' class='button-pannel remove-file-button'>
                    <img src='../image/ic_trash.png' alt='Icone' class='button-pannel-icon'>
                    Supprimer
                  </button>
                </form>
              </div>
            </div>
          <?php endif; ?>
        </div>
        <button class="hidePannelButton">
          <img src='../image/ic_plus.png' alt='Icone' class='open-pannel-icon'>
          Annale(s) 
        </button>
        <div class="pannelCoursAnnales" style="display: none;">
          <div class="pannelAdd">
            <p>Ajouter un annale :</p>
            <div class="fileinput">
              <form class="pannelAdd" enctype="multipart/form-data" action="addcoursannalememoire" method="post">
                @csrf
                  <input id="ue" name="ue" value="ue1" type="hidden">
                  <input id="type" name="type" value="annales" type="hidden">
                  <input class="custom-file-input" type="file" name="fichier">
                  <button type='submit' class='button-pannel'>
                    <img src='../image/ic_file_upload.png' alt='Icone' class='button-pannel-icon'>
                    Importer
                  </button>
                  <div class="progress">
                      <div class="bar"></div>
                      <div class="percent"></div>
                  </div>
              </form>
            </div>
          </div>
          <?php 
            if(session('role') === 'admin') {
              $files = App\Files::where('type','annales')->where('ue','ue1')->get();
            } else if(session('role') === 'professeur') {
              $files = App\Files::where('poster', session('name'))->where('type','annales')->where('ue','ue1')->get();
            }
            if(!$files->isEmpty()) : ?>
            <div class="pannelRemove">
              <p>Supprimer un/des annale(s) :</br>
              <i>* Cocher au moins un fichier pour pouvoir lancer une suppression.</i></p>
              <div class="fileinput">
                <form action='deletefiles' method='post'>
                @csrf
                  <ul>
                    <?php
                      foreach ($files as $file) : ?>
                        <li>
                            <?php echo '<input type="checkbox" id="cours" name="fichiers[]" value="'.$file->id .'"><label for="cours"><b>'. $file->name.'</b> posté par <i>'. $file->poster .'</i></label></br>' ?>
                        </li>
                    <?php endforeach; ?>
                  </ul>
                  <button type='submit' class='button-pannel remove-file-button'>
                    <img src='../image/ic_trash.png' alt='Icone' class='button-pannel-icon'>
                    Supprimer
                  </button>
                </form>
              </div>
            </div>
          <?php endif; ?>
        </div>
      </div>
      <button class="hidePannelButton">
        <img src='../image/ic_plus.png' alt='Icone' class='open-pannel-icon'>
        UE 2 : Infections associées aux soins : définitions, épidémiologie, facteurs de risque
      </button>
      <div class="pannelUe" style="display: none;">
        <button class="hidePannelButton">
          <img src='../image/ic_plus.png' alt='Icone' class='open-pannel-icon'>
          Cours 
        </button>
        <div class="pannelCoursAnnales" style="display: none;">
          <div class="pannelAdd">
            <p>Ajouter un cours :</p>
            <div class="fileinput">
              <form class="pannelAdd" enctype="multipart/form-data" action="addcoursannalememoire" method="post">
                @csrf
                  <input id="ue" name="ue" value="ue2" type="hidden">
                  <input id="type" name="type" value="cours" type="hidden">
                  <input class="custom-file-input" type="file" name="fichier">
                  <button type='submit' class='button-pannel'>
                    <img src='../image/ic_file_upload.png' alt='Icone' class='button-pannel-icon'>
                    Importer
                  </button>
                  <div class="progress">
                      <div class="bar"></div>
                      <div class="percent"></div>
                  </div>
              </form>
            </div>
          </div>
          <?php 
            if(session('role') === 'admin') {
              $files = App\Files::where('type','cours')->where('ue','ue2')->get();
            } else if(session('role') === 'professeur') {
              $files = App\Files::where('poster', session('name'))->where('type','cours')->where('ue','ue2')->get();
            }
            if(!$files->isEmpty()) : ?>
            <div class="pannelRemove">
              <p>Supprimer un/des cours :</br>
              <i>* Cocher au moins un fichier pour pouvoir lancer une suppression.</i></p>
              <div class="fileinput">
                <form action='deletefiles' method='post'>
                @csrf
                  <ul>
                    <?php
                      foreach ($files as $file) : ?>
                        <li>
                            <?php echo '<input type="checkbox" id="cours" name="fichiers[]" value="'.$file->id .'"><label for="cours"><b>'. $file->name.'</b> posté par <i>'. $file->poster .'</i></label></br>' ?>
                        </li>
                    <?php endforeach; ?>
                  </ul>
                  <button type='submit' class='button-pannel remove-file-button'>
                    <img src='../image/ic_trash.png' alt='Icone' class='button-pannel-icon'>
                    Supprimer
                  </button>
                </form>
              </div>
            </div>
          <?php endif; ?>
        </div>
        <button class="hidePannelButton">
          <img src='../image/ic_plus.png' alt='Icone' class='open-pannel-icon'>
          Annale(s) 
        </button>
        <div class="pannelCoursAnnales" style="display: none;">
          <div class="pannelAdd">
            <p>Ajouter un annale :</p>
            <div class="fileinput">
              <form class="pannelAdd" enctype="multipart/form-data" action="addcoursannalememoire" method="post">
                @csrf
                  <input id="ue" name="ue" value="ue2" type="hidden">
                  <input id="type" name="type" value="annales" type="hidden">
                  <input class="custom-file-input" type="file" name="fichier">
                  <button type='submit' class='button-pannel'>
                    <img src='../image/ic_file_upload.png' alt='Icone' class='button-pannel-icon'>
                    Importer
                  </button>
                  <div class="progress">
                      <div class="bar"></div>
                      <div class="percent"></div>
                  </div>
              </form>
            </div>
          </div>
          <?php 
            if(session('role') === 'admin') {
              $files = App\Files::where('type','annales')->where('ue','ue2')->get();
            } else if(session('role') === 'professeur') {
              $files = App\Files::where('poster', session('name'))->where('type','annales')->where('ue','ue2')->get();
            }
            if(!$files->isEmpty()) : ?>
            <div class="pannelRemove">
              <p>Supprimer un/des annale(s) :</br>
              <i>* Cocher au moins un fichier pour pouvoir lancer une suppression.</i></p>
              <div class="fileinput">
                <form action='deletefiles' method='post'>
                @csrf
                  <ul>
                    <?php
                      foreach ($files as $file) : ?>
                        <li>
                            <?php echo '<input type="checkbox" id="cours" name="fichiers[]" value="'.$file->id .'"><label for="cours"><b>'. $file->name.'</b> posté par <i>'. $file->poster .'</i></label></br>' ?>
                        </li>
                    <?php endforeach; ?>
                  </ul>
                  <button type='submit' class='button-pannel remove-file-button'>
                    <img src='../image/ic_trash.png' alt='Icone' class='button-pannel-icon'>
                    Supprimer
                  </button>
                </form>
              </div>
            </div>
          <?php endif; ?>
        </div>
      </div>      
      <button class="hidePannelButton">
        <img src='../image/ic_plus.png' alt='Icone' class='open-pannel-icon'>
        UE 3 : Audit clinique ciblé et épidémiologie appliquée à la lutte contre les IAS
      </button>
      <div class="pannelUe" style="display: none;">
        <button class="hidePannelButton">
          <img src='../image/ic_plus.png' alt='Icone' class='open-pannel-icon'>
          Cours 
        </button>
        <div class="pannelCoursAnnales" style="display: none;">
          <div class="pannelAdd">
            <p>Ajouter un cours :</p>
            <div class="fileinput">
              <form class="pannelAdd" enctype="multipart/form-data" action="addcoursannalememoire" method="post">
                @csrf
                  <input id="ue" name="ue" value="ue3" type="hidden">
                  <input id="type" name="type" value="cours" type="hidden">
                  <input class="custom-file-input" type="file" name="fichier">
                  <button type='submit' class='button-pannel'>
                    <img src='../image/ic_file_upload.png' alt='Icone' class='button-pannel-icon'>
                    Importer
                  </button>
                  <div class="progress">
                      <div class="bar"></div>
                      <div class="percent"></div>
                  </div>
              </form>
            </div>
          </div>
          <?php 
            if(session('role') === 'admin') {
              $files = App\Files::where('type','cours')->where('ue','ue3')->get();
            } else if(session('role') === 'professeur') {
              $files = App\Files::where('poster', session('name'))->where('type','cours')->where('ue','ue3')->get();
            }
            if(!$files->isEmpty()) : ?>
            <div class="pannelRemove">
              <p>Supprimer un/des cours :</br>
              <i>* Cocher au moins un fichier pour pouvoir lancer une suppression.</i></p>
              <div class="fileinput">
                <form action='deletefiles' method='post'>
                @csrf
                  <ul>
                    <?php
                      foreach ($files as $file) : ?>
                        <li>
                            <?php echo '<input type="checkbox" id="cours" name="fichiers[]" value="'.$file->id .'"><label for="cours"><b>'. $file->name.'</b> posté par <i>'. $file->poster .'</i></label></br>' ?>
                        </li>
                    <?php endforeach; ?>
                  </ul>
                  <button type='submit' class='button-pannel remove-file-button'>
                    <img src='../image/ic_trash.png' alt='Icone' class='button-pannel-icon'>
                    Supprimer
                  </button>
                </form>
              </div>
            </div>
          <?php endif; ?>
        </div>
        <button class="hidePannelButton">
          <img src='../image/ic_plus.png' alt='Icone' class='open-pannel-icon'>
          Annale(s) 
        </button>
        <div class="pannelCoursAnnales" style="display: none;">
          <div class="pannelAdd">
            <p>Ajouter un annale :</p>
            <div class="fileinput">
              <form class="pannelAdd" enctype="multipart/form-data" action="addcoursannalememoire" method="post">
                @csrf
                  <input id="ue" name="ue" value="ue3" type="hidden">
                  <input id="type" name="type" value="annales" type="hidden">
                  <input class="custom-file-input" type="file" name="fichier">
                  <button type='submit' class='button-pannel'>
                    <img src='../image/ic_file_upload.png' alt='Icone' class='button-pannel-icon'>
                    Importer
                  </button>
                  <div class="progress">
                      <div class="bar"></div>
                      <div class="percent"></div>
                  </div>
              </form>
            </div>
          </div>
          <?php 
            if(session('role') === 'admin') {
              $files = App\Files::where('type','annales')->where('ue','ue3')->get();
            } else if(session('role') === 'professeur') {
              $files = App\Files::where('poster', session('name'))->where('type','annales')->where('ue','ue3')->get();
            }
            if(!$files->isEmpty()) : ?>
            <div class="pannelRemove">
              <p>Supprimer un/des annale(s) :</br>
              <i>* Cocher au moins un fichier pour pouvoir lancer une suppression.</i></p>
              <div class="fileinput">
                <form action='deletefiles' method='post'>
                @csrf
                  <ul>
                    <?php
                      foreach ($files as $file) : ?>
                        <li>
                            <?php echo '<input type="checkbox" id="cours" name="fichiers[]" value="'.$file->id .'"><label for="cours"><b>'. $file->name.'</b> posté par <i>'. $file->poster .'</i></label></br>' ?>
                        </li>
                    <?php endforeach; ?>
                  </ul>
                  <button type='submit' class='button-pannel remove-file-button'>
                    <img src='../image/ic_trash.png' alt='Icone' class='button-pannel-icon'>
                    Supprimer
                  </button>
                </form>
              </div>
            </div>
          <?php endif; ?>
        </div>
      </div>      
      <button class="hidePannelButton">
        <img src='../image/ic_plus.png' alt='Icone' class='open-pannel-icon'>
        UE 4 : Prévention des infections associées aux soins
      </button>
      <div class="pannelUe" style="display: none;">
        <button class="hidePannelButton">
          <img src='../image/ic_plus.png' alt='Icone' class='open-pannel-icon'>
          Cours 
        </button>
        <div class="pannelCoursAnnales" style="display: none;">
          <div class="pannelAdd">
            <p>Ajouter un cours :</p>
            <div class="fileinput">
              <form class="pannelAdd" enctype="multipart/form-data" action="addcoursannalememoire" method="post">
                @csrf
                  <input id="ue" name="ue" value="ue4" type="hidden">
                  <input id="type" name="type" value="cours" type="hidden">
                  <input class="custom-file-input" type="file" name="fichier">
                  <button type='submit' class='button-pannel'>
                    <img src='../image/ic_file_upload.png' alt='Icone' class='button-pannel-icon'>
                    Importer
                  </button>
                  <div class="progress">
                      <div class="bar"></div>
                      <div class="percent"></div>
                  </div>
              </form>
            </div>
          </div>
          <?php 
            if(session('role') === 'admin') {
              $files = App\Files::where('type','cours')->where('ue','ue4')->get();
            } else if(session('role') === 'professeur') {
              $files = App\Files::where('poster', session('name'))->where('type','cours')->where('ue','ue4')->get();
            }
            if(!$files->isEmpty()) : ?>
            <div class="pannelRemove">
              <p>Supprimer un/des cours :</br>
              <i>* Cocher au moins un fichier pour pouvoir lancer une suppression.</i></p>
              <div class="fileinput">
                <form action='deletefiles' method='post'>
                @csrf
                  <ul>
                    <?php
                      foreach ($files as $file) : ?>
                        <li>
                            <?php echo '<input type="checkbox" id="cours" name="fichiers[]" value="'.$file->id .'"><label for="cours"><b>'. $file->name.'</b> posté par <i>'. $file->poster .'</i></label></br>' ?>
                        </li>
                    <?php endforeach; ?>
                  </ul>
                  <button type='submit' class='button-pannel remove-file-button'>
                    <img src='../image/ic_trash.png' alt='Icone' class='button-pannel-icon'>
                    Supprimer
                  </button>
                </form>
              </div>
            </div>
          <?php endif; ?>
        </div>
        <button class="hidePannelButton">
          <img src='../image/ic_plus.png' alt='Icone' class='open-pannel-icon'>
          Annale(s) 
        </button>
        <div class="pannelCoursAnnales" style="display: none;">
          <div class="pannelAdd">
            <p>Ajouter un annale :</p>
            <div class="fileinput">
              <form class="pannelAdd" enctype="multipart/form-data" action="addcoursannalememoire" method="post">
                @csrf
                  <input id="ue" name="ue" value="ue4" type="hidden">
                  <input id="type" name="type" value="annales" type="hidden">
                  <input class="custom-file-input" type="file" name="fichier">
                  <button type='submit' class='button-pannel'>
                    <img src='../image/ic_file_upload.png' alt='Icone' class='button-pannel-icon'>
                    Importer
                  </button>
                  <div class="progress">
                      <div class="bar"></div>
                      <div class="percent"></div>
                  </div>
              </form>
            </div>
          </div>
          <?php 
            if(session('role') === 'admin') {
              $files = App\Files::where('type','annales')->where('ue','ue4')->get();
            } else if(session('role') === 'professeur') {
              $files = App\Files::where('poster', session('name'))->where('type','annales')->where('ue','ue4')->get();
            }
            if(!$files->isEmpty()) : ?>
            <div class="pannelRemove">
              <p>Supprimer un/des annale(s) :</br>
              <i>* Cocher au moins un fichier pour pouvoir lancer une suppression.</i></p>
              <div class="fileinput">
                <form action='deletefiles' method='post'>
                @csrf
                  <ul>
                    <?php
                      foreach ($files as $file) : ?>
                        <li>
                            <?php echo '<input type="checkbox" id="cours" name="fichiers[]" value="'.$file->id .'"><label for="cours"><b>'. $file->name.'</b> posté par <i>'. $file->poster .'</i></label></br>' ?>
                        </li>
                    <?php endforeach; ?>
                  </ul>
                  <button type='submit' class='button-pannel remove-file-button'>
                    <img src='../image/ic_trash.png' alt='Icone' class='button-pannel-icon'>
                    Supprimer
                  </button>
                </form>
              </div>
            </div>
          <?php endif; ?>
        </div>
      </div>      
      <button class="hidePannelButton">
        <img src='../image/ic_plus.png' alt='Icone' class='open-pannel-icon'>
        UE 5 : Gestion des dispositifs médicaux et des locaux hospitaliers
      </button>
      <div class="pannelUe" style="display: none;">
        <button class="hidePannelButton">
          <img src='../image/ic_plus.png' alt='Icone' class='open-pannel-icon'>
          Cours 
        </button>
        <div class="pannelCoursAnnales" style="display: none;">
          <div class="pannelAdd">
            <p>Ajouter un cours :</p>
            <div class="fileinput">
              <form class="pannelAdd" enctype="multipart/form-data" action="addcoursannalememoire" method="post">
                @csrf
                  <input id="ue" name="ue" value="ue5" type="hidden">
                  <input id="type" name="type" value="cours" type="hidden">
                  <input class="custom-file-input" type="file" name="fichier">
                  <button type='submit' class='button-pannel'>
                    <img src='../image/ic_file_upload.png' alt='Icone' class='button-pannel-icon'>
                    Importer
                  </button>
                  <div class="progress">
                      <div class="bar"></div>
                      <div class="percent"></div>
                  </div>
              </form>
            </div>
          </div>
          <?php 
            if(session('role') === 'admin') {
              $files = App\Files::where('type','cours')->where('ue','ue5')->get();
            } else if(session('role') === 'professeur') {
              $files = App\Files::where('poster', session('name'))->where('type','cours')->where('ue','ue5')->get();
            }
            if(!$files->isEmpty()) : ?>
            <div class="pannelRemove">
              <p>Supprimer un/des cours :</br>
              <i>* Cocher au moins un fichier pour pouvoir lancer une suppression.</i></p>
              <div class="fileinput">
                <form action='deletefiles' method='post'>
                @csrf
                  <ul>
                    <?php
                      foreach ($files as $file) : ?>
                        <li>
                            <?php echo '<input type="checkbox" id="cours" name="fichiers[]" value="'.$file->id .'"><label for="cours"><b>'. $file->name.'</b> posté par <i>'. $file->poster .'</i></label></br>' ?>
                        </li>
                    <?php endforeach; ?>
                  </ul>
                  <button type='submit' class='button-pannel remove-file-button'>
                    <img src='../image/ic_trash.png' alt='Icone' class='button-pannel-icon'>
                    Supprimer
                  </button>
                </form>
              </div>
            </div>
          <?php endif; ?>
        </div>
        <button class="hidePannelButton">
          <img src='../image/ic_plus.png' alt='Icone' class='open-pannel-icon'>
          Annale(s) 
        </button>
        <div class="pannelCoursAnnales" style="display: none;">
          <div class="pannelAdd">
            <p>Ajouter un annale :</p>
            <div class="fileinput">
              <form class="pannelAdd" enctype="multipart/form-data" action="addcoursannalememoire" method="post">
                @csrf
                  <input id="ue" name="ue" value="ue5" type="hidden">
                  <input id="type" name="type" value="annales" type="hidden">
                  <input class="custom-file-input" type="file" name="fichier">
                  <button type='submit' class='button-pannel'>
                    <img src='../image/ic_file_upload.png' alt='Icone' class='button-pannel-icon'>
                    Importer
                  </button>
                  <div class="progress">
                      <div class="bar"></div>
                      <div class="percent"></div>
                  </div>
              </form>
            </div>
          </div>
          <?php 
            if(session('role') === 'admin') {
              $files = App\Files::where('type','annales')->where('ue','ue5')->get();
            } else if(session('role') === 'professeur') {
              $files = App\Files::where('poster', session('name'))->where('type','annales')->where('ue','ue5')->get();
            }
            if(!$files->isEmpty()) : ?>
            <div class="pannelRemove">
              <p>Supprimer un/des annale(s) :</br>
              <i>* Cocher au moins un fichier pour pouvoir lancer une suppression.</i></p>
              <div class="fileinput">
                <form action='deletefiles' method='post'>
                @csrf
                  <ul>
                    <?php
                      foreach ($files as $file) : ?>
                        <li>
                            <?php echo '<input type="checkbox" id="cours" name="fichiers[]" value="'.$file->id .'"><label for="cours"><b>'. $file->name.'</b> posté par <i>'. $file->poster .'</i></label></br>' ?>
                        </li>
                    <?php endforeach; ?>
                  </ul>
                  <button type='submit' class='button-pannel remove-file-button'>
                    <img src='../image/ic_trash.png' alt='Icone' class='button-pannel-icon'>
                    Supprimer
                  </button>
                </form>
              </div>
            </div>
          <?php endif; ?>
        </div>
      </div>      
      <button class="hidePannelButton">
        <img src='../image/ic_plus.png' alt='Icone' class='open-pannel-icon'>
        UE 6 : Communication et management de projets
      </button>
      <div class="pannelUe" style="display: none;">
        <button class="hidePannelButton">
          <img src='../image/ic_plus.png' alt='Icone' class='open-pannel-icon'>
          Cours 
        </button>
        <div class="pannelCoursAnnales" style="display: none;">
          <div class="pannelAdd">
            <p>Ajouter un cours :</p>
            <div class="fileinput">
              <form class="pannelAdd" enctype="multipart/form-data" action="addcoursannalememoire" method="post">
                @csrf
                  <input id="ue" name="ue" value="ue6" type="hidden">
                  <input id="type" name="type" value="cours" type="hidden">
                  <input class="custom-file-input" type="file" name="fichier">
                  <button type='submit' class='button-pannel'>
                    <img src='../image/ic_file_upload.png' alt='Icone' class='button-pannel-icon'>
                    Importer
                  </button>
                  <div class="progress">
                      <div class="bar"></div>
                      <div class="percent"></div>
                  </div>
              </form>
            </div>
          </div>
          <?php 
            if(session('role') === 'admin') {
              $files = App\Files::where('type','cours')->where('ue','ue6')->get();
            } else if(session('role') === 'professeur') {
              $files = App\Files::where('poster', session('name'))->where('type','cours')->where('ue','ue6')->get();
            }
            if(!$files->isEmpty()) : ?>
            <div class="pannelRemove">
              <p>Supprimer un/des cours :</br>
              <i>* Cocher au moins un fichier pour pouvoir lancer une suppression.</i></p>
              <div class="fileinput">
                <form action='deletefiles' method='post'>
                @csrf
                  <ul>
                    <?php
                      foreach ($files as $file) : ?>
                        <li>
                            <?php echo '<input type="checkbox" id="cours" name="fichiers[]" value="'.$file->id .'"><label for="cours"><b>'. $file->name.'</b> posté par <i>'. $file->poster .'</i></label></br>' ?>
                        </li>
                    <?php endforeach; ?>
                  </ul>
                  <button type='submit' class='button-pannel remove-file-button'>
                    <img src='../image/ic_trash.png' alt='Icone' class='button-pannel-icon'>
                    Supprimer
                  </button>
                </form>
              </div>
            </div>
          <?php endif; ?>
        </div>
        <button class="hidePannelButton">
          <img src='../image/ic_plus.png' alt='Icone' class='open-pannel-icon'>
          Annale(s) 
        </button>
        <div class="pannelCoursAnnales" style="display: none;">
          <div class="pannelAdd">
            <p>Ajouter un annale :</p>
            <div class="fileinput">
              <form class="pannelAdd" enctype="multipart/form-data" action="addcoursannalememoire" method="post">
                @csrf
                  <input id="ue" name="ue" value="ue6" type="hidden">
                  <input id="type" name="type" value="annales" type="hidden">
                  <input class="custom-file-input" type="file" name="fichier">
                  <button type='submit' class='button-pannel'>
                    <img src='../image/ic_file_upload.png' alt='Icone' class='button-pannel-icon'>
                    Importer
                  </button>
                  <div class="progress">
                      <div class="bar"></div>
                      <div class="percent"></div>
                  </div>
              </form>
            </div>
          </div>
          <?php 
            if(session('role') === 'admin') {
              $files = App\Files::where('type','annales')->where('ue','ue6')->get();
            } else if(session('role') === 'professeur') {
              $files = App\Files::where('poster', session('name'))->where('type','annales')->where('ue','ue6')->get();
            }
            if(!$files->isEmpty()) : ?>
            <div class="pannelRemove">
              <p>Supprimer un/des annale(s) :</br>
              <i>* Cocher au moins un fichier pour pouvoir lancer une suppression.</i></p>
              <div class="fileinput">
                <form action='deletefiles' method='post'>
                @csrf
                  <ul>
                    <?php
                      foreach ($files as $file) : ?>
                        <li>
                            <?php echo '<input type="checkbox" id="cours" name="fichiers[]" value="'.$file->id .'"><label for="cours"><b>'. $file->name.'</b> posté par <i>'. $file->poster .'</i></label></br>' ?>
                        </li>
                    <?php endforeach; ?>
                  </ul>
                  <button type='submit' class='button-pannel remove-file-button'>
                    <img src='../image/ic_trash.png' alt='Icone' class='button-pannel-icon'>
                    Supprimer
                  </button>
                </form>
              </div>
            </div>
          <?php endif; ?>
        </div>
      </div>      
      <button class="hidePannelButton">
        <img src='../image/ic_plus.png' alt='Icone' class='open-pannel-icon'>
        UE 7 : Responsabilité médicale en matière d’infection associée aux soins
      </button>
      <div class="pannelUe" style="display: none;">
        <button class="hidePannelButton">
          <img src='../image/ic_plus.png' alt='Icone' class='open-pannel-icon'>
          Cours 
        </button>
        <div class="pannelCoursAnnales" style="display: none;">
          <div class="pannelAdd">
            <p>Ajouter un cours :</p>
            <div class="fileinput">
              <form class="pannelAdd" enctype="multipart/form-data" action="addcoursannalememoire" method="post">
                @csrf
                  <input id="ue" name="ue" value="ue7" type="hidden">
                  <input id="type" name="type" value="cours" type="hidden">
                  <input class="custom-file-input" type="file" name="fichier">
                  <button type='submit' class='button-pannel'>
                    <img src='../image/ic_file_upload.png' alt='Icone' class='button-pannel-icon'>
                    Importer
                  </button>
                  <div class="progress">
                      <div class="bar"></div>
                      <div class="percent"></div>
                  </div>
              </form>
            </div>
          </div>
          <?php 
            if(session('role') === 'admin') {
              $files = App\Files::where('type','cours')->where('ue','ue7')->get();
            } else if(session('role') === 'professeur') {
              $files = App\Files::where('poster', session('name'))->where('type','cours')->where('ue','ue7')->get();
            }
            if(!$files->isEmpty()) : ?>
            <div class="pannelRemove">
              <p>Supprimer un/des cours :</br>
              <i>* Cocher au moins un fichier pour pouvoir lancer une suppression.</i></p>
              <div class="fileinput">
                <form action='deletefiles' method='post'>
                @csrf
                  <ul>
                    <?php
                      foreach ($files as $file) : ?>
                        <li>
                            <?php echo '<input type="checkbox" id="cours" name="fichiers[]" value="'.$file->id .'"><label for="cours"><b>'. $file->name.'</b> posté par <i>'. $file->poster .'</i></label></br>' ?>
                        </li>
                    <?php endforeach; ?>
                  </ul>
                  <button type='submit' class='button-pannel remove-file-button'>
                    <img src='../image/ic_trash.png' alt='Icone' class='button-pannel-icon'>
                    Supprimer
                  </button>
                </form>
              </div>
            </div>
          <?php endif; ?>
        </div>
        <button class="hidePannelButton">
          <img src='../image/ic_plus.png' alt='Icone' class='open-pannel-icon'>
          Annale(s) 
        </button>
        <div class="pannelCoursAnnales" style="display: none;">
          <div class="pannelAdd">
            <p>Ajouter un annale :</p>
            <div class="fileinput">
              <form class="pannelAdd" enctype="multipart/form-data" action="addcoursannalememoire" method="post">
                @csrf
                  <input id="ue" name="ue" value="ue7" type="hidden">
                  <input id="type" name="type" value="annales" type="hidden">
                  <input class="custom-file-input" type="file" name="fichier">
                  <button type='submit' class='button-pannel'>
                    <img src='../image/ic_file_upload.png' alt='Icone' class='button-pannel-icon'>
                    Importer
                  </button>
                  <div class="progress">
                      <div class="bar"></div>
                      <div class="percent"></div>
                  </div>
              </form>
            </div>
          </div>
          <?php 
            if(session('role') === 'admin') {
              $files = App\Files::where('type','annales')->where('ue','ue7')->get();
            } else if(session('role') === 'professeur') {
              $files = App\Files::where('poster', session('name'))->where('type','annales')->where('ue','ue7')->get();
            }
            if(!$files->isEmpty()) : ?>
            <div class="pannelRemove">
              <p>Supprimer un/des annale(s) :</br>
              <i>* Cocher au moins un fichier pour pouvoir lancer une suppression.</i></p>
              <div class="fileinput">
                <form action='deletefiles' method='post'>
                @csrf
                  <ul>
                    <?php
                      foreach ($files as $file) : ?>
                        <li>
                            <?php echo '<input type="checkbox" id="cours" name="fichiers[]" value="'.$file->id .'"><label for="cours"><b>'. $file->name.'</b> posté par <i>'. $file->poster .'</i></label></br>' ?>
                        </li>
                    <?php endforeach; ?>
                  </ul>
                  <button type='submit' class='button-pannel remove-file-button'>
                    <img src='../image/ic_trash.png' alt='Icone' class='button-pannel-icon'>
                    Supprimer
                  </button>
                </form>
              </div>
            </div>
          <?php endif; ?>
        </div>
      </div>      
      <button class="hidePannelButton">
        <img src='../image/ic_plus.png' alt='Icone' class='open-pannel-icon'>
        UE 8 : Qualité et gestion des risques dans les établissements de santé
      </button>
      <div class="pannelUe" style="display: none;">
        <button class="hidePannelButton">
          <img src='../image/ic_plus.png' alt='Icone' class='open-pannel-icon'>
          Cours 
        </button>
        <div class="pannelCoursAnnales" style="display: none;">
          <div class="pannelAdd">
            <p>Ajouter un cours :</p>
            <div class="fileinput">
              <form class="pannelAdd" enctype="multipart/form-data" action="addcoursannalememoire" method="post">
                @csrf
                  <input id="ue" name="ue" value="ue8" type="hidden">
                  <input id="type" name="type" value="cours" type="hidden">
                  <input class="custom-file-input" type="file" name="fichier">
                  <button type='submit' class='button-pannel'>
                    <img src='../image/ic_file_upload.png' alt='Icone' class='button-pannel-icon'>
                    Importer
                  </button>
                  <div class="progress">
                      <div class="bar"></div>
                      <div class="percent"></div>
                  </div>
              </form>
            </div>
          </div>
          <?php 
            if(session('role') === 'admin') {
              $files = App\Files::where('type','cours')->where('ue','ue8')->get();
            } else if(session('role') === 'professeur') {
              $files = App\Files::where('poster', session('name'))->where('type','cours')->where('ue','ue8')->get();
            }
            if(!$files->isEmpty()) : ?>
            <div class="pannelRemove">
              <p>Supprimer un/des cours :</br>
              <i>* Cocher au moins un fichier pour pouvoir lancer une suppression.</i></p>
              <div class="fileinput">
                <form action='deletefiles' method='post'>
                @csrf
                  <ul>
                    <?php
                      foreach ($files as $file) : ?>
                        <li>
                            <?php echo '<input type="checkbox" id="cours" name="fichiers[]" value="'.$file->id .'"><label for="cours"><b>'. $file->name.'</b> posté par <i>'. $file->poster .'</i></label></br>' ?>
                        </li>
                    <?php endforeach; ?>
                  </ul>
                  <button type='submit' class='button-pannel remove-file-button'>
                    <img src='../image/ic_trash.png' alt='Icone' class='button-pannel-icon'>
                    Supprimer
                  </button>
                </form>
              </div>
            </div>
          <?php endif; ?>
        </div>
        <button class="hidePannelButton">
          <img src='../image/ic_plus.png' alt='Icone' class='open-pannel-icon'>
          Annale(s) 
        </button>
        <div class="pannelCoursAnnales" style="display: none;">
          <div class="pannelAdd">
            <p>Ajouter un annale :</p>
            <div class="fileinput">
              <form class="pannelAdd" enctype="multipart/form-data" action="addcoursannalememoire" method="post">
                @csrf
                  <input id="ue" name="ue" value="ue8" type="hidden">
                  <input id="type" name="type" value="annales" type="hidden">
                  <input class="custom-file-input" type="file" name="fichier">
                  <button type='submit' class='button-pannel'>
                    <img src='../image/ic_file_upload.png' alt='Icone' class='button-pannel-icon'>
                    Importer
                  </button>
                  <div class="progress">
                      <div class="bar"></div>
                      <div class="percent"></div>
                  </div>
              </form>
            </div>
          </div>
          <?php 
            if(session('role') === 'admin') {
              $files = App\Files::where('type','annales')->where('ue','ue8')->get();
            } else if(session('role') === 'professeur') {
              $files = App\Files::where('poster', session('name'))->where('type','annales')->where('ue','ue8')->get();
            }
            if(!$files->isEmpty()) : ?>
            <div class="pannelRemove">
              <p>Supprimer un/des annale(s) :</br>
              <i>* Cocher au moins un fichier pour pouvoir lancer une suppression.</i></p>
              <div class="fileinput">
                <form action='deletefiles' method='post'>
                @csrf
                  <ul>
                    <?php
                      foreach ($files as $file) : ?>
                        <li>
                            <?php echo '<input type="checkbox" id="cours" name="fichiers[]" value="'.$file->id .'"><label for="cours"><b>'. $file->name.'</b> posté par <i>'. $file->poster .'</i></label></br>' ?>
                        </li>
                    <?php endforeach; ?>
                  </ul>
                  <button type='submit' class='button-pannel remove-file-button'>
                    <img src='../image/ic_trash.png' alt='Icone' class='button-pannel-icon'>
                    Supprimer
                  </button>
                </form>
              </div>
            </div>
          <?php endif; ?>
        </div>
      </div>      
      <button class="hidePannelButton">
        <img src='../image/ic_plus.png' alt='Icone' class='open-pannel-icon'>
        UE 9 : Pédagogie, informatique et anglais médical
      </button>
      <div class="pannelUe" style="display: none;">
        <button class="hidePannelButton">
          <img src='../image/ic_plus.png' alt='Icone' class='open-pannel-icon'>
          Cours 
        </button>
        <div class="pannelCoursAnnales" style="display: none;">
          <div class="pannelAdd">
            <p>Ajouter un cours :</p>
            <div class="fileinput">
              <form class="pannelAdd" enctype="multipart/form-data" action="addcoursannalememoire" method="post">
                @csrf
                  <input id="ue" name="ue" value="ue9" type="hidden">
                  <input id="type" name="type" value="cours" type="hidden">
                  <input class="custom-file-input" type="file" name="fichier">
                  <button type='submit' class='button-pannel'>
                    <img src='../image/ic_file_upload.png' alt='Icone' class='button-pannel-icon'>
                    Importer
                  </button>
                  <div class="progress">
                      <div class="bar"></div>
                      <div class="percent"></div>
                  </div>
              </form>
            </div>
          </div>
          <?php 
            if(session('role') === 'admin') {
              $files = App\Files::where('type','cours')->where('ue','ue9')->get();
            } else if(session('role') === 'professeur') {
              $files = App\Files::where('poster', session('name'))->where('type','cours')->where('ue','ue9')->get();
            }
            if(!$files->isEmpty()) : ?>
            <div class="pannelRemove">
              <p>Supprimer un/des cours :</br>
              <i>* Cocher au moins un fichier pour pouvoir lancer une suppression.</i></p>
              <div class="fileinput">
                <form action='deletefiles' method='post'>
                @csrf
                  <ul>
                    <?php
                      foreach ($files as $file) : ?>
                        <li>
                            <?php echo '<input type="checkbox" id="cours" name="fichiers[]" value="'.$file->id .'"><label for="cours"><b>'. $file->name.'</b> posté par <i>'. $file->poster .'</i></label></br>' ?>
                        </li>
                    <?php endforeach; ?>
                  </ul>
                  <button type='submit' class='button-pannel remove-file-button'>
                    <img src='../image/ic_trash.png' alt='Icone' class='button-pannel-icon'>
                    Supprimer
                  </button>
                </form>
              </div>
            </div>
          <?php endif; ?>
        </div>
        <button class="hidePannelButton">
          <img src='../image/ic_plus.png' alt='Icone' class='open-pannel-icon'>
          Annale(s) 
        </button>
        <div class="pannelCoursAnnales" style="display: none;">
          <div class="pannelAdd">
            <p>Ajouter un annale :</p>
            <div class="fileinput">
              <form class="pannelAdd" enctype="multipart/form-data" action="addcoursannalememoire" method="post">
                @csrf
                  <input id="ue" name="ue" value="ue9" type="hidden">
                  <input id="type" name="type" value="annales" type="hidden">
                  <input class="custom-file-input" type="file" name="fichier">
                  <button type='submit' class='button-pannel'>
                    <img src='../image/ic_file_upload.png' alt='Icone' class='button-pannel-icon'>
                    Importer
                  </button>
                  <div class="progress">
                      <div class="bar"></div>
                      <div class="percent"></div>
                  </div>
              </form>
            </div>
          </div>
          <?php 
            if(session('role') === 'admin') {
              $files = App\Files::where('type','annales')->where('ue','ue9')->get();
            } else if(session('role') === 'professeur') {
              $files = App\Files::where('poster', session('name'))->where('type','annales')->where('ue','ue9')->get();
            }
            if(!$files->isEmpty()) : ?>
            <div class="pannelRemove">
              <p>Supprimer un/des annale(s) :</br>
              <i>* Cocher au moins un fichier pour pouvoir lancer une suppression.</i></p>
              <div class="fileinput">
                <form action='deletefiles' method='post'>
                @csrf
                  <ul>
                    <?php
                      foreach ($files as $file) : ?>
                        <li>
                            <?php echo '<input type="checkbox" id="cours" name="fichiers[]" value="'.$file->id .'"><label for="cours"><b>'. $file->name.'</b> posté par <i>'. $file->poster .'</i></label></br>' ?>
                        </li>
                    <?php endforeach; ?>
                  </ul>
                  <button type='submit' class='button-pannel remove-file-button'>
                    <img src='../image/ic_trash.png' alt='Icone' class='button-pannel-icon'>
                    Supprimer
                  </button>
                </form>
              </div>
            </div>
          <?php endif; ?>
        </div>
      </div>      
      <button class="hidePannelButton">
        <img src='../image/ic_plus.png' alt='Icone' class='open-pannel-icon'>
        Mémoires
      </button>
      <div class="pannelUe" style="display: none;">
        <div class="pannelCoursAnnales">
          <div class="pannelAdd">
            <p>Ajouter un mémoire :</p>
            <div class="fileinput">
              <form class="pannelAdd" enctype="multipart/form-data" action="addcoursannalememoire" method="post">
                @csrf
                  <input id="ue" name="ue" value="memoires" type="hidden">
                  <input id="type" name="type" value="memoires" type="hidden">
                  <input class="custom-file-input" type="file" name="fichier">
                  <button type='submit' class='button-pannel'>
                    <img src='../image/ic_file_upload.png' alt='Icone' class='button-pannel-icon'>
                    Importer
                  </button>
                  <div class="progress">
                      <div class="bar"></div>
                      <div class="percent"></div>
                  </div>
              </form>
            </div>
          </div>
          <?php 
            if(session('role') === 'admin') {
              $files = App\Files::where('type','memoires')->where('ue','memoires')->get();
            } else if(session('role') === 'professeur') {
              $files = App\Files::where('poster', session('name'))->where('type','memoires')->where('ue','memoires')->get();
            }
            if(!$files->isEmpty()) : ?>
            <div class="pannelRemove">
              <p>Supprimer un/des mémoire(s) :</br>
              <i>* Cocher au moins un fichier pour pouvoir lancer une suppression.</i></p>
              <div class="fileinput">
                <form action='deletefiles' method='post'>
                @csrf
                  <ul>
                    <?php
                      foreach ($files as $file) : ?>
                        <li>
                            <?php echo '<input type="checkbox" id="cours" name="fichiers[]" value="'.$file->id .'"><label for="cours"><b>'. $file->name.'</b> posté par <i>'. $file->poster .'</i></label></br>' ?>
                        </li>
                    <?php endforeach; ?>
                  </ul>
                  <button type='submit' class='button-pannel remove-file-button'>
                    <img src='../image/ic_trash.png' alt='Icone' class='button-pannel-icon'>
                    Supprimer
                  </button>
                </form>
              </div>
            </div>
          <?php endif; ?>
        </div>
      </div>
    <?php endif; ?>
  <?php endif; ?>
@endsection

@section('footer-scripts')
 @include('scripts.script')
@endsection
