@extends('app')
@section('content')

<div class="nav_secondaire">
<h1 class="titre_page"> Recherche </h1>

@if ($errors->any())
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form method="get" action="{{ route('recherche') }}" class="recherche">
    <input class="input_text" type="text" name="q" placeholder="titre de la photo" value="{{ request('q') }}">

    <select class="select" name="tag">
        <option value="">Tous les tags</option>
        @foreach ($tags as $tag)
            <option value="{{ $tag->nom }}" @selected(request('tag') == $tag->nom)>#{{ $tag->nom }}</option>
        @endforeach
    </select>

    <select class="select" name="tri">
        <option value="">Plus récentes d'abord</option>
        <option value="note_desc" @selected(request('tri') == 'note_desc')>Meilleure note d'abord</option>
        <option value="note_asc" @selected(request('tri') == 'note_asc')>Moins bonne note d'abord</option>
        <option value="album_recent" @selected(request('tri') == 'album_recent')>Album le plus récent</option>
        <option value="album_ancien" @selected(request('tri') == 'album_ancien')>Album le plus ancien</option>
    </select>

    <input type="submit" value="Rechercher">
    <a class="réinitialiser" href="{{ route('recherche') }}">Réinitialiser</a>
</form>
</div>

<div class="container album">
    @forelse ($photos as $photo)
        <div class="posts">
            <img id="image_album" src="{{ $photo->url }}" alt="{{ $photo->titre }}" width="300">
            <div id="caption_album">
                {{ $photo->titre }} (note : {{ $photo->note }}/5)<br>
                Album : {{ $photo->album->titre }}
                ({{ \Carbon\Carbon::parse($photo->album->creation)->format('d/m/Y') }})
            </div>
            @if ($photo->tags->isNotEmpty())
                <div class="tags">
                    @foreach ($photo->tags as $tag)
                        <span>#{{ $tag->nom }}</span>
                    @endforeach
                </div>
            @endif
        </div>
    @empty
        <p>Aucune photo ne correspond à votre recherche.</p>
    @endforelse
</div>

@endsection