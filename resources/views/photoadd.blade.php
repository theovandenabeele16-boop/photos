@extends('app')
@section('content')

<h1 class="titre_page"> Ajouter des photos </h1>

@if ($errors->any())
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form method="post" action="{{ route('photoadd') }}" enctype="multipart/form-data">
    @csrf

    <input class="input_text" type="text" name="titre" placeholder="titre" value="{{ old('titre') }}" required>
    <br>
    <input type="file" name="image" accept="image/*" required>
    <br>
    <input class="input_text" type="number" name="note" min="0" max="5" placeholder="max 5" value="{{ old('note') }}" required style="width:100px;">
    <br>

    <select class="select" name="album_id">
        <option value="">— Aucun album —</option>
        @foreach ($albums as $album)
            <option value="{{ $album->id }}" @selected(old('album_id') == $album->id)>
                {{ $album->titre }}
            </option>   
        @endforeach
    </select>
    <br>

    <input class="input_text" type="text" name="tags" placeholder="tags séparés par des virgules" value="{{ old('tags') }}">
    <br>

    <input type="submit" value="Ajouter la photo">
</form>

@endsection