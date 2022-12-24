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
    <p style="text-align: center;">Vous trouverez ci-dessous la liste des utilisateurs pour lesquels vous avez le pouvoir d'effectuer des actions sur leur rôle :</p>
    <?php if(session('role') === 'admin') : ?>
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
    <?php endif; ?>
@endsection
