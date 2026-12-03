@extends('temlog')

@section('content')
<div class="container register">

    <h1>Inscription</h1>

    @if ($errors->any())
        <ul style="color:red">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form class="form_register" method="POST" action="{{ route('register') }}" >
        @csrf
        <input type="text" name="name" value="{{ old('name') }}" placeholder="nom" required><br><br>
        <input type="email" name="email" value="{{ old('email') }}" placeholder="email" required><br><br>
        <input type="password" name="password" placeholder="mot de passe" required><br><br>
        <input type="password" name="password_confirmation" placeholder="confirmer le mot de passe" required><br><br>
        <button type="submit">S'inscrire</button>
    </form>

    <a id="compte" href="{{ route('login') }}">Déjà un compte ?</a>

</div>

@endsection