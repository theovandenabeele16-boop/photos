<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Album Photo</title>
    <link rel="stylesheet" href="app.css">
    <link rel="stylesheet" href="{{ URL::asset('css/index.css') }}">

</head>

<header>
<nav id="main-menu">
    <a href='#'> Recherche </a>
    <a href={{ route('album') }}> Albums </a>
    {{-- <a href={{ route('creerphoto') }}> Ajouter des photos </a> --}}
</nav>

<nav id="user-menu">
    <a href={{ route('logout') }}> Logout </a>
</nav>
</header>

<body class="container">
    @yield('content')
</body>
</html>