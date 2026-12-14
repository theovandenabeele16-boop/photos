@extends('app')
@section('content')

<div class="nav_secondaire">
<h1 class="titre_page"> Albums </h1>

<form method="get" action="{{ route('album') }}" class="recherche">
    <select class="select" name="album" onchange="this.form.submit()">
        <option value="">Tous les albums</option>
        @foreach ($choixAlbums as $choix)
            <option value="{{ $choix->id }}" @selected(request('album') == $choix->id)>
                {{ $choix->titre }}
            </option>
        @endforeach
    </select>

    <select class="select" name="tri" onchange="this.form.submit()">
        <option value="recent" @selected(request('tri', 'recent') == 'recent')>Plus récent</option>
        <option value="ancien" @selected(request('tri') == 'ancien')>Moins récent</option>
    </select>

    <a class="réinitialiser" href="{{ route('album') }}">Réinitialiser</a>
</form>
</div>

@forelse ($albums as $album)
    <h1 id="titre_album">{{ $album->titre }}</h1>

    <div class="container album">

        @forelse ($album->photos as $photo)

            <div class="posts">
                <img id="image_album" src="{{ $photo->url }}" alt="{{ $photo->titre }}">
                <div id="caption_album">{{ $photo->titre }} (note : {{ $photo->note }}/5)</div>
                <br>

                    <div class="tags">
                        @foreach ($photo->tags as $tag)
                            <span>#{{ $tag->nom }}</span>
                        @endforeach
                    </div>

                    <form method="post" action="{{ route('photodelete', $photo) }}" onsubmit="return confirm('Supprimer cette photo ?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="supprimer">Supprimer</button>
                    </form>
                </div>

        @empty
            <p>Cet album est vide.</p>
        @endforelse

    </div>

@empty
    <p>Pas d'album pour le moment</p>
@endforelse

@if ($sansAlbum->isNotEmpty())

    <h1 id="titre_album">Sans album</h1>
    <div class="container album">

        @foreach ($sansAlbum as $photo)

            <div class="posts">
                <img id="image_album" src="{{ $photo->url }}" alt="{{ $photo->titre }}" width="300">
                <div id="caption_album">{{ $photo->titre }} (note : {{ $photo->note }}/5)

                @if ($photo->tags->isNotEmpty())
                    <div class="tags">

                        @foreach ($photo->tags as $tag)
                            <span>#{{ $tag->nom }}</span>
                        @endforeach

                    </div>
                @endif
                
            </div>
        @endforeach
    </div>
@endif



@endsection