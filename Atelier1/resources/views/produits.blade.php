@extends('layouts.app')
@section('title', 'Produits')
@section('content')
    <h2>Liste des produits</h2>
    <table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Prix</th>
            <th>Disponibilite</th>
        </tr>
    </thead>

    <tbody>
        @foreach($produits as $produit)
            <tr>
                <td>{{ $produit['id'] }}</td>
                <td>
                    <a href="{{ route("produits.detail", ['id' => $produit['id']]) }}">{{ $produit['nom'] }}</a>
                </td>
                <td>{{ $produit['prix'] }} MAD</td>
                <td>
                    @if($produit['stock'] > 0)
                        Disponible
                    @else
                        Rupture de stock
                    @endif
                </td>
            </tr>
        @endforeach
    </tbody>
    </table>
@endsection