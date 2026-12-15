@extends('app')
@section('content')

<h1 id="titre_album">Ajouter une photo</h1>

@if ($errors->any())
    <ul class="erreurs">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form method="post" action="{{ route('photoadd') }}" enctype="multipart/form-data" class="formulaire">
    @csrf

    <label for="titre">Titre</label>
    <input type="text" id="titre" name="titre" value="{{ old('titre') }}" required>

    <label for="image">Photo</label>
    <input type="file" id="image" name="image" accept="image/*" required>

    <label for="note">Note (de 0 à 5)</label>
    <input type="number" id="note" name="note" min="0" max="5" value="{{ old('note') }}" required>

    <label for="album_id">Album</label>
    <select id="album_id" name="album_id">
        <option value="">— Album par défaut —</option>
        @foreach ($albums as $album)
            <option value="{{ $album->id }}" @selected(old('album_id') == $album->id)>{{ $album->titre }}</option>
        @endforeach
    </select>

    <label for="tags">Tags</label>
    <input type="text" id="tags" name="tags" placeholder="vacances, mer, été" value="{{ old('tags') }}">

    <input type="submit" value="Ajouter la photo">
</form>

@endsection