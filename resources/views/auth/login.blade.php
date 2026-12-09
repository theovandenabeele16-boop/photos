@extends('temlog')
@section('content')
<div class="container login">

    <h1 class="salut">Connexion</h1>

    @if ($errors->any())
        <ul style="color:red">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{route("login")}}" method="post" class="form_login">
        @csrf
        
        <input type="email" name="email" value="{{ old('email') }}" required placeholder="email" /><br /><br />
        <input type="password" name="password" value="{{ old('password') }}" required placeholder="password" /><br />

        <div class="remember">
            Remember me<input type="checkbox" name="remember"   /><br />
        </div>

        <a href="{{ route('login') }}"><input type="submit" /></a><br />
    </form>

    <div id="register">
        <p>Si c'est la première fois que t'es là :</p>
        <a href="{{ route("register") }}">Register</a>
    </div>

</div>
@endsection