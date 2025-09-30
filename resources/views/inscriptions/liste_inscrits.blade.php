@extends('adminlte::page')

@section('title', 'Liste des inscrits')

@section('content')
<div class="card shadow rounded mx-auto mt-5" style="max-width: 900px;">
    <div class="card-header bg-primary text-white text-center">
        <h3 class="mb-0">
            <i class="fas fa-users"></i> Liste des inscrits par formation
        </h3>
    </div>

    <div class="card-body">
        @if($formations->isEmpty())
            <div class="alert alert-secondary text-center">
                Aucun inscrit pour le moment.
            </div>
        @else
            <table class="table table-bordered table-hover mt-3">
                <thead class="thead-light">
                    <tr>
                        <th>Nom de la formation</th>
                        <th>Nombre d'inscrits</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($formations as $formation)
                        <tr>
                            <td>{{ $formation->nom_formation }}</td>
                            <td>{{ $formation->inscriptions_count }}</td>
                            <td>
                                <a href="{{ route('formations.showInscrits', $formation->id) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-eye"></i> Voir les inscrits
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
@endsection
