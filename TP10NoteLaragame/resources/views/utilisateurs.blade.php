@extends('layout.connectedapp')

@section('title-page','Utilisateurs')

@section('breadcrum')
  @parent
    <a href="welcome">Cours et annales</a> / 
    <a class="actualBreadcrum" href="utilisateurs">
      Utilisateurs
    </a>
@endsection

@section('title-content',"Utilisateurs")

@section('main-content')
  @parent
    @include('shared.message')
    <p style="text-align: center;">Vous trouverez ci-dessous la liste des utilisateurs triés par :</p>
    <div class="typeusers">
      <label for="typeusers1"><input type="radio" class="typeusers" id="typeusers1" value="divAllUsers" checked>Tous</label>
      <label for="typeusers2"><input type="radio" class="typeusers" id="typeusers2" value="divAdminsUsers">Administrateurs</label>
      <label for="typeusers3"><input type="radio" class="typeusers" id="typeusers3" value="divProfsUsers">Professeurs</label>
      <label for="typeusers4"><input type="radio" class="typeusers" id="typeusers4" value="divElevesUsers">Élèves</label>
      <label for="typeusers5"><input type="radio" class="typeusers" id="typeusers5" value="divStagiairesUsers">Stagiaires</label>
      <label for="typeusers6"><input type="radio" class="typeusers" id="typeusers6" value="divPublicUsers">Public</label>
    </div>
    <div id="divAllUsers" class="users" style="display: flex;">
      <?php 
      $users = App\UserEloquent::get();
      foreach ($users as $user) :
        switch ($user->role) {
          case 'admin':
              $class = 'admin';
              break;
          case 'professeur':
              $class = 'prof';
              break;
          case 'élève':
              $class = 'eleve';
              break;
          case 'stagiaire':
              $class = 'stagiaire';
              break;
          case 'public':
              $class = 'public';
              break;
        }
        echo "<a href='profil/".$user->name."' class='".$class."'><p><b>".$user->name."</b></br>".$user->role."</p></a>";
      endforeach; ?>
    </div>
    <div id="divAdminsUsers" class="users" style="display: none;">
      <?php 
      $users = App\UserEloquent::where('role', ['admin'])->get();
      foreach ($users as $user) :
        echo "<a href='profil/".$user->name."' class='admin'><p><b>".$user->name."</b></br>".$user->role."</p></a>";
      endforeach; ?>
    </div>
    <div id="divProfsUsers" class="users" style="display: none;">
      <?php 
      $users = App\UserEloquent::where('role', ['professeur'])->get();
      foreach ($users as $user) :
        echo "<a href='profil/".$user->name."' class='prof'><p><b>".$user->name."</b></br>".$user->role."</p></a>";
      endforeach; ?>
    </div>
    <div id="divElevesUsers" class="users" style="display: none;">
      <?php 
      $users = App\UserEloquent::where('role', ['élève'])->get();
      foreach ($users as $user) :
        echo "<a href='profil/".$user->name."' class='eleve'><p><b>".$user->name."</b></br>".$user->role."</p></a>";
      endforeach; ?>
    </div>
    <div id="divStagiairesUsers" class="users" style="display: none;">
      <?php 
      $users = App\UserEloquent::where('role', ['stagiaire'])->get();
      foreach ($users as $user) :
        echo "<a href='profil/".$user->name."' class='stagiaire'><p><b>".$user->name."</b></br>".$user->role."</p></a>";
      endforeach; ?>
    </div>
    <div id="divPublicUsers" class="users" style="display: none;">
      <?php 
      $users = App\UserEloquent::where('role', ['public'])->get();
      foreach ($users as $user) :
        echo "<a href='profil/".$user->name."' class='public'><p><b>".$user->name."</b></br>".$user->role."</p></a>";
      endforeach; ?>
    </div>
@endsection
