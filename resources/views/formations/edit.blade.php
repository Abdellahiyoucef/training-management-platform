@extends('adminlte::page')

@section('title', 'Modifier Formation')

@section('content_header')
<h3 class="text-center text-muted">Modifier Formation</h3>

@endsection

@section('content')
    <div class="d-flex justify-content-center">
        <div class="card" style="width: 70%; min-height: 300px;"> 
            <div class="card-body p-5">
                <form action="{{ route('formations.update', $formation) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label for="nom_formation">Nom de la formation</label>
                        <input type="text" name="nom_formation" id="nom_formation" class="form-control" 
                               value="{{ old('nom_formation', $formation->nom_formation) }}" required>
                    </div>

                    <div class="form-group">
                        <label for="periode_formation">Période</label>
                        <input type="text" name="periode_formation" id="periode_formation" class="form-control" 
                               value="{{ old('periode_formation', $formation->periode_formation) }}" required>
                    </div>

                    <button type="submit" class="btn btn-dark w-100 mt-4">Mettre à jour</button>
                </form>
            </div>
        </div>
    </div>
@endsection
