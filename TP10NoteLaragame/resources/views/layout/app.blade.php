<!DOCTYPE html>
<html lang="en" dir="ltr">
  <head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="../form.css">
    <link rel="stylesheet" href="form.css">
    <title>@yield('titre')</title>
  </head>
  <body>
    <main>
      <div class="login-page">
        <div class="form">
          @section('main-content')
          @show
          @include('shared.message')
        </div>
      </div>
    </main>
  </body>
</html>
