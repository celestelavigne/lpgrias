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
    <p style="text-align: center;">Vous trouverez ci-dessous la liste des utilisateurs pour lesquels vous pouvez effectuer une action sur leur rôle :</p>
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
    @include('shared.message')
    <p style="text-align: center;">Vous trouverez ci-dessous la liste des utilisateurs triés par :</p>
    <div class="typeusers">
      <label for="typeusers1"><input type="radio" class="typeusers" id="typeusers1" value="divAllUsers" checked>Tous</label>
      <label for="typeusers2"><input type="radio" class="typeusers" id="typeusers2" value="divAdminsUsers">Administrateurs</label>
      <label for="typeusers3"><input type="radio" class="typeusers" id="typeusers3" value="divProfsUsers">Professeurs</label>
      <label for="typeusers4"><input type="radio" class="typeusers" id="typeusers4" value="divElevesUsers">Élèves</label>
      <label for="typeusers5"><input type="radio" class="typeusers" id="typeusers5" value="divPublicUsers">Public</label>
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
    <div id="divPublicUsers" class="users" style="display: none;">
      <?php 
      $users = App\UserEloquent::where('role', ['public'])->get();
      foreach ($users as $user) :
        echo "<a href='profil/".$user->name."' class='public'><p><b>".$user->name."</b></br>".$user->role."</p></a>";
      endforeach; ?>
    </div>
@endsection
