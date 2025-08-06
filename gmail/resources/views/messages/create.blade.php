@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Créer un nouveau message</h2>

    <form method="POST" action="{{ route('messages.store') }}">
        @csrf

        @include('messages.form')

        <button type="submit" class="btn btn-success">Envoyer</button>
        <a href="{{ route('messages.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>
@endsection
