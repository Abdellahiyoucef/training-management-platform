@extends('adminlte::page')

@section('title', 'Modifier Planning')

@section('content_header')
    <h1>Modifier un Planning</h1>
@endsection

@section('content')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('plannings.update', $planning) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label for="nom_formateur"> Nom_Formateur</label>
                    <input type="text" name="nom_formateur" id="nom_formateur" class="form-control" value="{{ old('nom_formateur', $planning->nom_formateur) }}" required>
                </div>
                <div class="form-group">
                    <label for="date_début">Date_Début</label>
                    <input type="date" name="date_début" id="date_début" class="form-control" value="{{ old('date_début', $planning->date_début) }}" required>
                </div>
                <div class="form-group">
                    <label for="date_fin">Date_Fin</label>
                    <input type="date" name="date_fin" id="date_fin" class="form-control" value="{{ old('date_fin', $planning->date_fin) }}" required>
                </div>
                <div class="form-group">
                    <label for="lieu_formation">Lieu_Formation</label>
                    <input type="text" name="lieu_formation" id="lieu_formation" class="form-control" value="{{ old('lieu_formation', $planning->lieu_formation) }}" required>
                </div>
                <div class="form-group">
                    <label for="formation_id">Formation</label>
                    <select name="formation_id" id="formation_id" class="form-control" required>
                        @foreach($formations as $formation)
                            <option value="{{ $formation->id }}" {{ $formation->id == $planning->formation_id ? 'selected' : '' }}>
                                {{ $formation->nom_formation }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Mettre à jour</button>
            </form>
        </div>
    </div>
@endsection
