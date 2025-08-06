@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Détails du message</h2>

    <p><strong>Type :</strong> {{ $message->typeMessage }}</p>
    <p><strong>Contenu :</strong> {{ $message->contenu }}</p>
    <p><strong>Envoyé par :</strong> {{ $message->utilisateurEnvoyeur->prenom ?? '-' }}</p>
    <p><strong>Reçu par :</strong> {{ $message->utilisateurReceveur->prenom ?? '-' }}</p>

    <a href="{{ route('messages.index') }}" class="btn btn-secondary">Retour</a>
    <a href="{{ route('messages.edit', $message->id) }}" class="btn btn-warning">Modifier</a>
</div>
@endsection
