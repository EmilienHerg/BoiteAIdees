@extends('layouts.layout')
@section('content')
    <div class="card">
        <div class="card-body bg-light">
            <h3 class="mb-4">Modifier une idée</h3>
            <form action="{{ route('ideas.update', $idea) }}" method="POST">
                @csrf
                @method('put')
                <div class="mb-3">
                    <label for="title" class="label-form">Titre</label>
                    <input type="text" name="title" id="title" value="{{ old('title', $idea->title) }}"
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
                        required>{{ old('content', $idea->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <button type="submit" class="btn btn-primary">Modifier l'idée</button>
            </form>
        </div>
    </div>
@endsection
