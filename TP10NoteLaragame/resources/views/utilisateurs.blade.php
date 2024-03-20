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
    <p style="text-align: center;">Vous trouverez ci-dessous la liste des utilisateurs triés par :</p>
    <div class="container">
      <input type="radio" name="users" id="users1" value="all" checked>
      <label for="users1">Tous</label>

      <input type="radio" name="users" id="users1" value="admins">
      <label for="users1">Administrateurs</label>
      
      <input type="radio" name="users" id="users2" value="profs">
      <label for="users2">Professeurs</label>
      
      <input type="radio" name="users" id="users3" value="eleves">
      <label for="users3">Élèves</label>
      
      <input type="radio" name="users" id="users4" value="public">
      <label for="users4">Public</label>
    </div>
    <div class="users">
      <?php
        if(isset($_POST['users'])) {
          $users = $_POST['users'];
          switch($users) {
              case 'all':
                $users = App\UserEloquent::get();
                  break;
              case 'admins':
                $users = App\UserEloquent::where('role', ['admin'])->get();
                  break;
              case 'profs':
                $users = App\UserEloquent::where('role', ['professeur'])->get();
                  break;
              case 'eleves':
                $users = App\UserEloquent::where('role', ['élève'])->get();
                  break;
              case 'public':
                  $users = App\UserEloquent::where('role', ['public'])->get();
                  break;
              default:
                  $users = App\UserEloquent::get();
          }
        }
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
          echo "<a href='ue1' class='".$class."'><p><b>".$user->name."</b></br>".$user->role."</p></a>";
        endforeach; ?>
    </div>
@endsection
