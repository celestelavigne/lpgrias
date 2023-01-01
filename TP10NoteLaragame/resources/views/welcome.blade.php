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
  <?php else: ?>
    <p style="text-align: center;">Vous trouverez ci-dessous les liens d'accès aux différents cours, annales et mémoires de la licence pro. GRIAS :</p>  
    <div class="coursEtAnnales">
      <a href="ue1">
        <span>UE 1</span>
        <p>Microbiologie des infections associées aux soins</p>
      </a>
      <a href="ue2">
        <span>UE 2</span>
        <p>Infections associées aux soins : définitions, épidémiologie, facteurs de risque</p>
      </a>
      <a href="ue3">
        <span>UE 3</span>
        <p>Audit clinique ciblé et épidémiologie appliquée à la lutte contre les IAS</p>
      </a>
      <a href="ue4">
        <span>UE 4</span>
        <p>Prévention des infections associées aux soins</p>
      </a>
      <a href="ue5">
        <span>UE 5</span>
        <p>Gestion des dispositifs médicaux et des locaux hospitaliers</p>
      </a>
      <a href="ue6">
        <span>UE 6</span>
        <p>Communication et management de projets</p>
      </a>
      <a href="ue7">
        <span>UE 7</span>
        <p>Responsabilité médicale en matière d’infection associée aux soins</p>
      </a>
      <a href="ue8">
        <span>UE 8</span>
        <p>Qualité et gestion des risques dans les établissements de santé</p>
      </a>
      <a href="ue9">
        <span>UE 9</span>
        <p>Pédagogie, informatique et anglais médical</p>
      </a>
      <a href="memoires">
        <span>Mémoires</span>
      </a>
    </div>
    
    <?php if(session('role') === 'professeur') : ?>
      <h4>Panneau de suppression cours, annales et mémoires</h4>
      @include('shared.message')
      <p class="alertinfo">Vous pouvez supprimer uniquement les fichiers que <b>vous</b> avez mis en ligne.</p>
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
    <?php endif; ?>

    <?php if(session('role') === 'admin') : ?>
      <h4>Panneau de suppression cours, annales et mémoires</h4>
      @include('shared.message')
      <p class="alertinfo">Vous pouvez supprimer tous les fichiers peut importe l'auteur.</p>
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
    <?php endif; ?>
  <?php endif; ?>
@endsection

@section('footer-scripts')
 @include('scripts.script')
@endsection
