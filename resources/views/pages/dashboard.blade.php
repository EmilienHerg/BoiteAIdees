@extends('layouts.layout')
@section('content')
    <div>
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('ideas.index') }}" method="GET" class="mb-3">
            <div class="mb-3">
                <label for="search" class="label-form">Filtre</label>
                <input type="text" name="search" id="search" value="{{ request('search') }}"
                    class="form-control
                    @error('search')
                        is-invalid
                    @enderror">
                @error('search')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary">Rechercher</button>
        </form>

        <h3>Mes idées</h3>
        @if (count($ideas))
            <table class="table">
                <tr>
                    <th scope="col">Titre</th>
                    <th scope="col">Description</th>
                    <th scope="col">Statut</th>
                    <th scope="col">Créée le</th>
                    <th scope="col"></th>
                </tr>

                @foreach ($ideas as $idea)
                    <tr class="">
                        <td scope="row">{{ $idea->title }}</td>
                        <td>{{ $idea->description }}</td>
                        <td class="font-italic">{{ $idea->status }}</td>
                        <td>{{ $idea->created_at }}</td>
                        <td>
                            @if ($idea->status === 'Soumise')
                                <div class="d-flex flex-row gap-1">
                                    <a href="{{ route('ideas.edit', $idea) }}" class="btn btn-primary">Modifier</a>
                                    <form action="{{ route('ideas.destroy', $idea) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">Supprimer</button>
                                    </form>
                                </div>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </table>
        @else
            <div class="my-4">Vous n'avez encore eu aucune idée ...</div>
        @endif
        <a href="{{ route('ideas.create') }}" class="btn btn-primary">+ Soumettre une idée</a>
    </div>
@endsection
