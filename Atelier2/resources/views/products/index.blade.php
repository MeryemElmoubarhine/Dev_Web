@extends("layout/app")
@section("content")
    <h1>List des produits</h1>
    @session("success")
        <p style="color: green">
            {{ $value }}
        </p>
    @endsession
    <table>
        <thead>
            <th>ID</th>
            <th>Nom</th>
            <th>Prix</th>
            <th>Quantité</th>
            <th>Action</th>
        </thead>
        <tbody>
            @foreach ($products as $p)
                <tr>
                    <td>{{ $p["id"] }}</td>
                    <td>
                        <a href="{{ route("products.show", $p) }}">{{ $p["name"] }}</a>
                    </td>
                    <td>{{ $p["price"] }}</td>
                    <td>{{ $p["quantity"] }}</td>
                    <td>
                        <a href="{{ route("products.edit", $p) }}">Modifier</a>
                        <form style="display: inline-block" action="{{ route("products.destroy", $p) }}" method="post">
                            @method("DELETE")
                            @csrf
                            <button type="submit">
                                Supprimer
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection