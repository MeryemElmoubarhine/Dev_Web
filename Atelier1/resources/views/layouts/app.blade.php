<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title')</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
        }

        nav {
            display: flex;
            background: #1e3a5f;
            padding-inline: 20px;
        }

        nav a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 15px;
            cursor: pointer;
        }

        nav a:hover {
            background: #152944;
        }

        main {
            margin-top: 30px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 10px;
        }
    </style>
</head>

<body>

    <header>
        <h1>Catalogue Informatique</h1>
    </header>

    <nav>
        <a href="{{ route('accueil') }}">
            Accueil
        </a>

        <a href="{{ route('produits') }}">
            Produits
        </a>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer>
        <hr>
        <p>HESTIM - Developpement Web Full Stack</p>
    </footer>

</body>

</html>