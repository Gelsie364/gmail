@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Liste des utilisateurs</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('utilisateurs.create') }}" class="btn btn-primary mb-3">Ajouter un utilisateur</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Date de naissance</th>
                <th>Numéro de téléphone</th>
                <th>Email</th>
                <th>Créé le</th>
                <th>Mis à jour le</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($utilisateurs as $utilisateur)
                <tr>
                    <td>{{ $utilisateur->id }}</td>
                    <td>{{ $utilisateur->nom }}</td>
                    <td>{{ $utilisateur->prenom }}</td>
                    <td>{{ \Carbon\Carbon::parse($utilisateur->date_de_naissance)->format('d/m/Y') }}</td>
                    <td>{{ $utilisateur->numero_telephone }}</td>
                    <td>{{ $utilisateur->email }}</td>
                    <td>{{ $utilisateur->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $utilisateur->updated_at->format('d/m/Y H:i') }}</td>
                    <td>
                        <a href="{{ route('utilisateurs.show', $utilisateur->id) }}" class="btn btn-info btn-sm">Voir</a>
                        <a href="{{ route('utilisateurs.edit', $utilisateur->id) }}" class="btn btn-warning btn-sm">Modifier</a>
                        <form action="{{ route('utilisateurs.destroy', $utilisateur->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Supprimer cet utilisateur ?')">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
