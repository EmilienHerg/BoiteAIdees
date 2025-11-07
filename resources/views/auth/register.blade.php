@extends('layouts.layout')
@section('content')
    <div class="d-flex justify-content-center">
        <div class="card w-50">
            <div class="card-body bg-light">
                <h2>Inscription</h2>
                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label">Nom</label>
                        <input type="text" name="name" id="name"
                            class="form-control @error('name')
                    is-invalid
                @enderror"
                            required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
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
                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label">Confirmation du mot de passe</label>
                        <input type="password" name="password_confirmation" id="password" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary">S'inscrire</button>
                </form>
            </div>
        </div>
    </div>
@endsection
