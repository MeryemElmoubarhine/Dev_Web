@extends("layout/app")
@section("content")
    <h1>Détaile du produits</h1>
    <table>
        <thead>
            <th>Champ</th>
            <th>Valeur</th>
        </thead>
        <tbody>
            <tr>
                <td>Nome</td>
                <td>{{ $product["name"] }}</td>
            </tr>
            <tr>
                <td>Prix</td>
                <td>{{ $product["price"] }}</td>
            </tr>
            <tr>
                <td>Quantité</td>
                <td>{{ $product["quantity"] }}</td>
            </tr>
        </tbody>
    </table>
@endsection