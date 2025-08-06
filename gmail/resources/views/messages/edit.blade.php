@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Modifier le message</h2>

    <form method="POST" action="{{ route('messages.update', $message->id) }}">
        @csrf
        @method('PUT')

        @include('messages.form', ['edit' => true])

        <button type="submit" class="btn btn-primary">Mettre à jour</button>
        <a href="{{ route('messages.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>
@endsection
