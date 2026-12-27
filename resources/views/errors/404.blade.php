@extends('layouts.app', ['page' => 'error'])

@section('title', 'BCPAD - Page introuvable')

@section('content')
    <div class="container" style="padding: 140px 0; text-align: center;">
        <h2>Sorry</h2>
        <p class="flow-text">Cette page n'existe pas ou plus !</p>
        <p><a href="{{ route('home') }}" class="btn" style="background-color:#f27420; color:#fff;">Retour à l'accueil</a></p>
    </div>
@endsection
