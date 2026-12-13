<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="{{ asset("css/") }}">
</head>

<body>
    <header>
        <nav>
            <a href="{{ route("index") }}">Acceuile</a>
            <a href="{{ route("products.index") }}">List des produits</a>
            <a href="{{ route("products.create") }}">Ajouter un produits</a>
        </nav>
    </header>
    @yield('content')
</body>

</html>