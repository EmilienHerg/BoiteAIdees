@extends('layouts.layout')
@section('content')
    <div>
        <p>Bienvenue sur la boîte à idées !</p>
    </div>
    <div>
        @guest
            <p>Connectez-vous ou inscrivez-vous !</p>
            <a class="btn btn-primary" href="{{ route('login') }}">Connexion</a>
            <a class="btn btn-primary" href="{{ route('register') }}">Inscription</a>
        @endguest
    </div>
@endsection
