@extends('adminlte::page')

@section('title', 'Modifier un Training')

@section('content_header')
<h3 class="text-center text-muted">Modifier un Planning </h3>

@endsection

@section('content')
    <div class="d-flex justify-content-center">
        <div class="card" style="width: 70%; min-height: 400px;">
            <div class="card-body p-4">
                <form action="{{ route('plannings.update', $planning) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <!-- Nom du Formateur -->
                        <div class="form-group col-md-6">
                            <label for="nom_formateur">Nom du Formateur</label>
                            <input type="text" name="nom_formateur" id="nom_formateur" class="form-control"
                                   value="{{ old('nom_formateur', $planning->nom_formateur) }}" required>
                            @error('nom_formateur')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <!-- Lieu de Formation -->
                        <div class="form-group col-md-6">
                            <label for="lieu_formation">Lieu du Training</label>
                            <input type="text" name="lieu_formation" id="lieu_formation" class="form-control"
                                   value="{{ old('lieu_formation', $planning->lieu_formation) }}" required>
                            @error('lieu_formation')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <!-- Date de Début -->
                        <div class="form-group col-md-6">
                            <label for="date_début">Date de Début</label>
                            <input type="date" name="date_début" id="date_début" class="form-control"
                                   value="{{ old('date_début', $planning->date_début) }}" required>
                            @error('date_début')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <!-- Date de Fin -->
                        <div class="form-group col-md-6">
                            <label for="date_fin">Date de Fin</label>
                            <input type="date" name="date_fin" id="date_fin" class="form-control"
                                   value="{{ old('date_fin', $planning->date_fin) }}" required>
                            @error('date_fin')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <!-- Training -->
                        <div class="form-group col-md-12">
                            <label for="formations_id">Training</label>
                            <select name="formations_id" id="formations_id" class="form-control" required>
                                <option value="" disabled>Choisissez un training</option>
                                @foreach($formations as $formation)
                                    <option value="{{ $formation->id }}"
                                        {{ old('formations_id', $planning->formations_id) == $formation->id ? 'selected' : '' }}>
                                        {{ $formation->nom_formation }}
                                    </option>
                                @endforeach
                            </select>
                            @error('formations_id')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                    <button type="submit" class="btn btn-dark w-100 mt-4">Mettre à jour</button>
                </form>
            </div>
        </div>
    </div>
@endsection
