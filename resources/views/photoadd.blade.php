@extends('app')
@section('content')

<form method="post">
    @csrf
    <input type="text" name="Titre" placeholder="titre" value="{{ old('titre') }}">
    <br>
    <input type="text" name="image" required placeholder="url de l'image"value="{{ old('image') }}">
    <br>
</form>