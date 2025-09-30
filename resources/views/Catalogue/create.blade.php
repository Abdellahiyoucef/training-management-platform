@extends('adminlte::page')

@section('title', 'Créer un Contenu de Catalogue')

@section('content_header')
<h3 class="text-center text-muted">Créer un Contenu de Catalogue</h3>

@endsection

@section('content')
    <div class="d-flex justify-content-center">
        <div class="card" style="width: 70%; min-height: 300px;">
            <div class="card-body p-5">
                <form action="{{ route('catalogue.store') }}" method="POST">
                    @csrf

                    {{-- Sélection de la formation --}}
                    <div class="form-group mb-3">
                        <label for="formations_id">Formation:</label>
                        <select name="formations_id" id="formations_id" class="form-control" required>
                            <option value="">-- Sélectionnez une formation --</option>
                            @foreach($formations as $formation)
                                <option value="{{ $formation->id }}">{{ $formation->nom_formation }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Description --}}
                    <div class="form-group mb-3">
                        <label for="description">Description:</label>
                        <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror" placeholder="Entrez la description de la formation" rows="4" required>{{ old('description') }}</textarea>
                        @error('description')
                            <span class="error invalid-feedback d-block">{{ $message }}</span>
                        @enderror
                    </div>

                    <hr>

                    {{-- Modules --}}
                    <h4 class="text-primary mb-3">Modules</h4>

                    <div id="modules">
                        <div class="module border p-3 mb-3 rounded">
                            <input type="text" name="temps[]" class="form-control mb-2" placeholder="Durée du module" required>
                            <input type="text" name="titres[]" class="form-control mb-2" placeholder="Titre du module" required>
                            <textarea name="objectifs[]" class="form-control mb-2" placeholder="Objectifs du module" required></textarea>
                        </div>
                    </div>

                    <div class="text-right mb-4">
                        <button type="button" onclick="ajouterModule()" class="btn btn-outline-primary">
                            <i class="fas fa-plus"></i> Ajouter un autre module
                        </button>
                    </div>

                    <div class="form-group text-center">
                        <button type="submit" class="btn btn-dark w-100 mt-4">Valider</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('js')
<script>
    function ajouterModule() {
        var module = `
            <div class="module border p-3 mb-3 rounded">
                <input type="text" name="temps[]" class="form-control mb-2" placeholder="Durée du module" required>
                <input type="text" name="titres[]" class="form-control mb-2" placeholder="Titre du module" required>
                <textarea name="objectifs[]" class="form-control mb-2" placeholder="Objectifs du module" required></textarea>
            </div>
        `;
        document.getElementById('modules').insertAdjacentHTML('beforeend', module);
    }
</script>
@endsection
