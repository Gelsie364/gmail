@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Détails de l'utilisateur</h2>
    
    <p><strong>Nom :</strong> {{ $utilisateur->nom }}</p>
    <p><strong>Prénom :</strong> {{ $utilisateur->prenom }}</p>
    <p><strong>Date de naissance :</strong> {{ $utilisateur->date_de_naissance }}</p>
    <p><strong>Téléphone :</strong> {{ $utilisateur->numero_telephone }}</p>
    <p><strong>Email :</strong> {{ $utilisateur->email }}</p>

    <a href="{{ route('utilisateurs.index') }}" class="btn btn-secondary">Retour à la liste</a>
    <a href="{{ route('utilisateurs.edit', $utilisateur->id) }}" class="btn btn-warning">Modifier</a>
</div>
@endsection
