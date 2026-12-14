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
    <a href="{{ route('recherche') }}"> Recherche </a>   
    <a href="{{ route('album') }}"> Albums </a>
    <a href="{{ route('photoadd') }}"> Ajouter des photos </a>
    <a href="{{ route('albumadd') }}"> Creer un album</a>
</nav>

<nav id="user-menu">
    <a href={{ route('logout') }}> Logout </a>
</nav>
</header>

<body class="container">
    @yield('content')

    <script>

    document.addEventListener('click', (e) => {
        const img = e.target.closest('.posts img');
        document.querySelectorAll('.posts img.zoom').forEach((i) => i !== img && i.classList.remove('zoom'));
        if (img) img.classList.toggle('zoom');
    });

    </script>
    
</body>
</body>
</html>