@extends('app')
@section('content')

<h1 id="titre_album">Créer un album</h1>

@if ($errors->any())
    <ul class="erreurs">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form method="post" action="{{ route('albumadd') }}" class="formulaire">
    @csrf

    <label for="titre">Nom de l'album</label>
    <input type="text" id="titre" name="titre" value="{{ old('titre') }}" required>

    <input type="submit" value="Créer l'album">
</form>

@endsection