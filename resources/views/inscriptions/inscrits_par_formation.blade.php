@extends('adminlte::page')

@section('title', 'Liste des inscrits')

@section('content')
<div class="card shadow rounded mx-auto mt-5" style="max-width: 900px;">
    <div class="card-header bg-primary text-white text-center">
        <h3 class="mb-0">
            <i class="fas fa-users"></i> Liste des inscrits pour la formation :
            <strong>{{ $formation->nom_formation }}</strong>
        </h3>
    </div>
    <div class="card-body">

        @if($inscrits->isEmpty())
            <div class="alert alert-light text-center mb-0" role="alert">
                Aucun inscrit pour cette formation.
            </div>
        @else
            <table class="table table-striped table-bordered mt-4">
                <thead class="table-light">
                    <tr>
                        <th>Nom</th>
                        <th>Email</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($inscrits as $inscrit)
                        <tr>
                            <td>{{ $inscrit->user->name }}</td>
                            <td>
                                <a 
                                    href="https://mail.google.com/mail/?view=cm&fs=1&to={{ $inscrit->user->email }}&su=Inscription à la formation {{ urlencode($formation->nom_formation) }}"
                                    target="_blank"
                                >
                                    {{ $inscrit->user->email }}
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

        <div class="d-flex justify-content-between mt-4">
    <a href="{{ route('formations.inscrits') }}" class="btn btn-dark">
        <i class="fas fa-arrow-left"></i> Retour à la liste des formations
    </a>
</div>
    </div>
</div>
@endsection
