@extends('adminlte::page')

@section('title', 'Créer un Contenu de Catalogue')

@section('content_header')
    <h1 class="text-center">Créer un Contenu de Catalogue</h1>
@endsection

@section('content')
    <div class="d-flex justify-content-center">
        <div class="card" style="width: 70%; min-height: 300px;">
            <div class="card-body p-5">
                <form action="{{ route('catalogue.store') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label for="nom_modul">Module</label>
                        <input type="text" name="nom_modul" id="nom_modul" class="form-control" placeholder="Entrez le nom du module" required>
                    </div>

                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea name="description" id="description" class="form-control" rows="5" placeholder="Entrez la description" required></textarea>
                    </div>

                    <button type="submit" class="btn btn-dark w-100 mt-4">Enregistrer</button>
                </form>
            </div>
        </div>
    </div>
@endsection
