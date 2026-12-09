@extends('app')
@section('content')

@forelse ($albums as $album )
    <h1 id="titre_album">{{ $album->titre }}</h1>

<div class="container album">
    @forelse ($album->photos as $photo)
    <div class="posts">
        <img id="image_album" src="{{ $photo->url }}" alt="{{ $photo->titre }}" width="300" referrerpolicy="no-referrer">
        <figcaption id="caption_album">{{ $photo->titre }} (note : {{ $photo->note }}/5)</figcaption>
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
            <figcaption id="caption_album">{{ $photo->titre }} (note : {{ $photo->note }}/5)</figcaption>
        </div>
        @endforeach
        </div>
    @endif

@endsection