@extends('adminlte::page')

@section('title', 'Ajouter un Planning')

@section('content_header')
    <h1 class="text-center">Ajouter un Planning</h1>
@endsection

@section('content')
    <div class="d-flex justify-content-center">
        <div class="card" style="width: 80%; min-height: 500px;">
            <div class="card-body p-4">
                <form action="{{ route('plannings.store') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label for="nom_formateur">Nom du Formateur</label>
                        <input type="text" name="nom_formateur" id="nom_formateur" class="form-control" 
                               placeholder="Entrez le nom du formateur" required>
                    </div>

                    <div class="form-group">
                        <label for="date_début">Date de Début</label>
                        <input type="date" name="date_début" id="date_début" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label for="date_fin">Date de Fin</label>
                        <input type="date" name="date_fin" id="date_fin" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label for="lieu_formation">Lieu de Formation</label>
                        <input type="text" name="lieu_formation" id="lieu_formation" class="form-control" 
                               placeholder="Entrez le lieu de formation" required>
                    </div>

                    <div class="form-group">
                        <label for="formation_id">Formation</label>
                        <select name="formation_id" id="formation_id" class="form-control" required>
                            <option value="" disabled selected>Choisissez une formation</option>
                            @foreach($formations as $formation)
                                <option value="{{ $formation->id }}">{{ $formation->nom_formation }}</option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="btn btn-dark w-100 mt-4">Enregistrer</button>
                </form>
            </div>
        </div>
    </div>
@endsection
