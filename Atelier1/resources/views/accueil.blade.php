@extends('layouts.app')
@section('title', 'Accueil')
@section('content')
    <h2>{{ $titre }}</h2>
    <p>Ecole : {{ $ecole }}</p>

    <p>Formation : {{ $formation }}</p>

    <p>
        Bienvenue dans notre application
        developpee avec Laravel.
    </p>

@endsection