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
    <div>
      <form method="post" id="formTypeUsers" action="refreshusers">
        @csrf
        <input type="radio" name="typeusers" class="radio" id="typeusers1" value="all" checked>
        <label for="typeusers1">Tous</label>
        
        <input type="radio" name="typeusers" class="radio" id="typeusers1" value="admins">
        <label for="typeusers1">Administrateurs</label>
        
        <input type="radio" name="typeusers" class="radio" id="typeusers2" value="profs">
        <label for="typeusers2">Professeurs</label>
        
        <input type="radio" name="typeusers" class="radio" id="typeusers3" value="eleves">
        <label for="typeusers3">Élèves</label>
        
        <input type="radio" name="typeusers" class="radio" id="typeusers4" value="public">
        <label for="typeusers4">Public</label>
      </form>
    </div>
    <div id="resultat" class="users">
      @if(isset($typeusers))
        @switch($typeusers)
          @case('all')
            <?php $users = App\UserEloquent::get(); ?>
            @break
          @case ('admins')
            <?php $users = App\UserEloquent::where('role', ['admin'])->get(); ?>
            @break
          @case ('profs')
            <?php $users = App\UserEloquent::where('role', ['professeur'])->get(); ?>
            @break
          @case ('eleves')
            <?php $users = App\UserEloquent::where('role', ['élève'])->get(); ?>
            @break
          @case ('public')
            <?php $users = App\UserEloquent::where('role', ['public'])->get(); ?>
            @break
          @default
            <?php $users = App\UserEloquent::get(); ?>
        @endswitch
      @else
        <?php $users = App\UserEloquent::get(); ?>
      @endif
      <?php /*$users = App\UserEloquent::get();*/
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
