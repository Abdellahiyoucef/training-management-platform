@extends('adminlte::page')

@section('title', 'Ajouter une Formation')

@section('content_header')
<h3 class="text-center text-muted">Ajouter une Formation</h3>

@endsection

@section('content')
    <div class="d-flex justify-content-center">
    <div class="card" style="width: 70%; min-height: 300px;"> 
    <div class="card-body p-5">
    <form action="{{ route('formations.store') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="nom_formation">Nom de la formation</label>
                        <input type="text" name="nom_formation" id="nom_formation" class="form-control" placeholder="Entrez le nom de la formation" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="periode_formation">Période</label>
                        <input type="text" name="periode_formation" id="periode_formation" class="form-control" placeholder="Entrez la période de formation" required>
                    </div>
                    
                    <button type="submit" class="btn btn-dark w-100 mt-4">Enregistrer</button>
                </form>
            </div>
        </div>
    </div>
@endsection
