@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Créer un nouvel utilisateur</h2>

    <form method="POST" action="{{ route('utilisateurs.store') }}">
        @csrf

        @include('utilisateurs.form')

        <button type="submit" class="btn btn-success">Enregistrer</button>
        <a href="{{ route('utilisateurs.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>
@endsection
