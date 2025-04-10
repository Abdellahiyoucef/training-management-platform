@extends('adminlte::page')

@section('title', 'Modifier le Contenu du Catalogue')

@section('content_header')
    <h1 class="text-center">Modifier le Contenu du Catalogue</h1>
@endsection

@section('content')
    <div class="d-flex justify-content-center">
        <div class="card" style="width: 70%; min-height: 300px;">
            <div class="card-body p-5">
                <form action="{{ route('catalogue.update', $catalogue) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label for="nom_modul">Module</label>
                        <input type="text" name="nom_modul" id="nom_modul" class="form-control" 
                               value="{{ old('nom_modul', $catalogue->nom_modul) }}" 
                               placeholder="Enter module name" required>
                    </div>

                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea name="description" id="description" class="form-control" rows="5" 
                                  placeholder="Enter description" required>{{ old('description', $catalogue->description) }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-dark w-100 mt-4">Mettre à jour</button>
                </form>
            </div>
        </div>
    </div>
@endsection
