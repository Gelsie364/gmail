@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Modifier l'utilisateur</h2>

    <form method="POST" action="{{ route('utilisateurs.update', $utilisateur->id) }}">
        @csrf
        @method('PUT')

        @include('utilisateurs.form', ['edit' => true])

        <button type="submit" class="btn btn-primary">Mettre à jour</button>
        <a href="{{ route('utilisateurs.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>
@endsection
