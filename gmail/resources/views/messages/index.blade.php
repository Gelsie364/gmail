@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Liste des messages</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('messages.create') }}" class="btn btn-primary mb-3">Créer un message</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Sujet</th>
                <th>Type</th>
                <th>Statut</th>
                <th>Date d'envoi</th>
                <th>Expéditeur</th>
                <th>Destinataires</th>
                <th>Contenu</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($messages as $message)
                <tr>
                    <td>{{ $message->sujet }}</td>
                    <td>{{ ucfirst($message->type) }}</td>
                    <td>{{ ucfirst($message->statut) }}</td>
                    <td>{{ $message->dateEnvoie ? \Carbon\Carbon::parse($message->dateEnvoie)->format('d/m/Y H:i') : '—' }}</td>
                    <td>{{ $message->expediteur->prenom ?? '—' }} {{ $message->expediteur->nom ?? '' }}</td>
                    <td>
                        @foreach($message->destinataires as $dest)
                            <span class="badge bg-secondary">{{ $dest->prenom }} {{ $dest->nom }}</span>
                        @endforeach
                    </td>
                    <td>{{ Str::limit($message->contenu, 50) }}</td>
                    <td>
                        <a href="{{ route('messages.show', $message->id) }}" class="btn btn-info btn-sm">Voir</a>
                        <a href="{{ route('messages.edit', $message->id) }}" class="btn btn-warning btn-sm">Modifier</a>
                        <form action="{{ route('messages.destroy', $message->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ce message ?')">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
