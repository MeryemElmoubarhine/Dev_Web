@extends('layouts.app')
@section('title', 'Detail du produit')
@section('content')
    <h2>{{ $produit['nom'] }}</h2>
    <p>Prix : <strong>{{ $produit['prix'] }} MAD</strong></p>
    <a href="{{ route('produits') }}">Retour au catalogue</a>
 @endsection