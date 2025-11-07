@extends('layouts.layout')
@section('content')
    <div class="d-flex justify-content-center">
        <div class="card w-50">
            <div class="card-body bg-light">
                <h2>Connexion</h2>
                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label">Mail</label>
                        <input type="email" name="email" id="email"
                            class="form-control @error('email')
                    is-invalid
                @enderror"
                            required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Mot de passe</label>
                        <input type="password" name="password" id="password"
                            class="form-control @error('password')
                    is-invalid
                @enderror"
                            required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary">Se connecter</button>
                </form>
            </div>
        </div>
    </div>
@endsection
