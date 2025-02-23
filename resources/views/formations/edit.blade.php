@extends('adminlte::page')

@section('title', 'Modifier Formation')

@section('content_header')
    <h1>Modifier Formation</h1>
@endsection

@section('content')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('formations.update', $formation) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label for="nom_formation">Formation Name</label>
                    <input type="text" name="nom_formation" id="nom_formation" class="form-control" value="{{ old('nom_formation', $formation->nom_formation) }}" required>
                </div>
                <div class="form-group">
                    <label for="periode_formation">Period</label>
                    <input type="text" name="periode_formation" id="periode_formation" class="form-control" value="{{ old('periode_formation', $formation->periode_formation) }}" required>
                </div>
                <button type="submit" class="btn btn-primary">Mettre à jour</button>
            </form>
        </div>
    </div>
@endsection
