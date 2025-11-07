@extends('layouts.layout')
@section('content')
    <div class="card bg-light">
        <div class="card-body">
            <h3 class="mb-4">Soumettre une idée</h3>
            <form action="{{ route('ideas.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="title" class="label-form">Titre</label>
                    <input type="text" name="title" id="title"
                        class="form-control @error('title')
                is-invalid @enderror" required>
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="description" class="label-form">Description de l'idée</label>
                    <textarea rows="4" type="text" name="description" id="description"
                        class="form-control
                    @error('description')
                        is-invalid
                    @enderror"
                        required></textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <button type="submit" class="btn btn-primary">Ajouter votre idée</button>
            </form>
        </div>
    </div>
@endsection
