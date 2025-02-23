@extends('adminlte::page')

@section('title', 'Edit Catalogue Content')

@section('content_header')
    <h1>Edit Catalogue Content</h1>
@endsection

@section('content')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('catalogue.update', $catalogue) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label for="nom_modul">Module </label>
                    <input type="text" name="nom_modul" id="nom_modul" class="form-control" value="{{ old('nom_modul', $catalogue->nom_modul) }}" required>
                </div>
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea name="description" id="description" class="form-control" rows="5" required>{{ old('description', $catalogue->description) }}</textarea>
                </div>
                <button type="submit" class="btn btn-primary">Mettre à jour</button>
            </form>
        </div>
    </div>
@endsection
