@extends('app')
@section('content')

@if ($errors->any())
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form method="post" action="{{ route('albumadd') }}">
    @csrf
    <input type="text" name="titre" placeholder="nom de l'album" value="{{ old('titre') }}" required>
    <br>
    <input type="submit" value="Créer l'album">
</form>

@endsection