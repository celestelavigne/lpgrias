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
    <p style="text-align: center;">Vous trouverez ci-dessous la liste de tous les utilisateurs :</p>
    <div class="users">
      <?php
        $users = App\UserEloquent::whereNotIn('role', ['admin'])->get();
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
