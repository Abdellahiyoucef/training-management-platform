@extends('adminlte::page')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4 text-center">Liste des Formations</h2>
    <ul class="list-group">
            @can('Afficher-Feedbacks')

        @foreach($formations as $formation)
            <li class="list-group-item d-flex justify-content-between align-items-center">
                {{ $formation->formation->nom_formation }}
                <a href="{{ route('feedbacks.show', ['planning' => $formation->id, 'section' => 'logistique']) }}" class="btn btn-primary btn-sm">
                <i class="fas fa-eye"></i>  Voir Résultats</a>
            </li>
        @endforeach
        @endcan
    </ul>
</div>
@endsection
