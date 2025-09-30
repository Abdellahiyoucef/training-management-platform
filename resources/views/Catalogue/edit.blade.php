@extends('adminlte::page')

@section('title', 'Modifier un Contenu de Catalogue')

@section('content_header')
<h3 class="text-center text-muted">Modifier un Contenu de Catalogue</h3>
@endsection

@section('content')
    <div class="d-flex justify-content-center">
        <div class="card" style="width: 70%; min-height: 300px;">
            <div class="card-body p-5">
            <form action="{{ route('catalogue.update', $formation->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="form-group mb-3">
    <label for="formations_id">Formation:</label>
    <select name="formations_id" id="formations_id" class="form-control" required>
        <option value="">-- Sélectionnez une formation --</option>
        @foreach($formations as $formation)
            <option value="{{ $formation->id }}"
                {{ $formation->id == $modules->first()->formations_id ? 'selected' : '' }}>
                {{ $formation->nom_formation }}
            </option>
        @endforeach
    </select>
</div>


    {{-- Description (prends la première par exemple) --}}
    <div class="form-group mb-3">
        <label>Description:</label>
        <textarea name="description" class="form-control" required>{{ $modules->first()->description }}</textarea>
    </div>

    <h4 class="text-primary mb-3">Modules</h4>

    <div id="modules">
        @foreach($modules as $module)
            <div class="module border p-3 mb-3 rounded">
                <input type="hidden" name="ids[]" value="{{ $module->id }}">
                <input type="text" name="temps[]" class="form-control mb-2" value="{{ $module->duree }}" placeholder="Durée du module" required>
                <input type="text" name="titres[]" class="form-control mb-2" value="{{ $module->module }}" placeholder="Titre du module" required>
                <textarea name="objectifs[]" class="form-control mb-2" placeholder="Objectifs du module" required>{{ $module->objectifs }}</textarea>
            </div>
        @endforeach
    </div>
    <button type="button" class="btn btn-outline-primary mb-3" onclick="ajouterModule()">autres
    modules</button>

    <button type="submit" class="btn btn-dark w-100 mt-4">Mettre à jour</button>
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
