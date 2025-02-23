@extends('adminlte::page')

@section('title', 'Ajouter un Planning')

@section('content_header')
    <h1>Ajouter un  Planning</h1>
@endsection

@section('content')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('plannings.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="nom_formateur">Nom_Formateur</label>
                    <input type="text" name="nom_formateur" id="nom_formateur" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="date_début">Date_Début</label>
                    <input type="date" name="date_début" id="date_début" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="date_fin">Date_Fin</label>
                    <input type="date" name="date_fin" id="date_fin" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="lieu_formation">Lieu_Formation</label>
                    <input type="text" name="lieu_formation" id="lieu_formation" class="form-control" required>
                </div>
                <div class="form-group">
    <label for="formation_id">Formation</label>
    <select name="formation_id" id="formation_id" class="form-control" required>
        @foreach($formations as $formation)
            <option value="{{ $formation->id }}">{{ $formation->nom_formation }}</option>
        @endforeach
    </select>
</div>
                <button type="submit" class="btn btn-primary">save</button>
            </form>
        </div>
    </div>
@endsection
