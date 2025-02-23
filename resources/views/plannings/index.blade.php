@extends('adminlte::page')

@section('title', 'Plannings')

@section('content_header')
    <h1>Plannings</h1>
@endsection

@section('content')
    <div class="card">
        <div class="card-header">
            <a href="{{ route('plannings.create') }}" class="btn btn-primary">Ajouter un Planning</a>
        </div>
        <div class="card-body">
            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nom_Formateur</th>
                        <th>Date_Début</th>
                        <th>Date_Fin</th>
                        <th>Lieu_Formation</th>
                        <th>Formation</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($plannings as $planning)
                        <tr>
                            <td>{{ $planning->id }}</td>
                            <td>{{ $planning->nom_formateur }}</td>
                            <td>{{ $planning->date_début }}</td>
                            <td>{{ $planning->date_fin }}</td>
                            <td>{{ $planning->lieu_formation }}</td>
                            <td>{{ $planning->formation->nom_formation }}</td>
                            <td>
                            <a href="{{ route('formulaires.create', ['planning_id' => $planning->id]) }}" class="btn btn-primary">
                                Créer le lien de formation</a>
                                <!-- <a href="{{ route('formulaires.create') }}" class="btn btn-primary">Créer le lien de formation</a> -->
                                <a href="{{ route('plannings.edit', $planning) }}" class="btn btn-warning btn-sm">Modifier</a>
                                <form action="{{ route('plannings.destroy', $planning) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet Planning ?')">Supprimer</button>
                                    </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
