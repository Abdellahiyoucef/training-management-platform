@extends('adminlte::page')

@section('title', 'Détails du Catalogue')

@section('content_header')
<h5 class="text-muted">Formation / {{ $catalogue->formation->nom_formation }}</h5>
@endsection

@section('content')
    <!-- Carte unique pour tout afficher -->
    <div class="card">
       
        <div class="card-body">
        <h2 class="fw-bold">{{ $catalogue->formation->nom_formation }}</h2>
        <p class="fs-1">{{ $catalogue->description }}</p>
        </div>

        <!-- Modules de la Formation -->
     
        <div class="card-body">
            @if($catalogue->formation && $catalogue->formation->catalogues->count())
                <table class="table table-bordered">
                <thead class="bg-primary text-white">
                <tr>
                            <th>Module</th>
                            <th>Objectifs</th>
                            <th>Durée</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($catalogue->formation->catalogues as $module)
                            <tr>
                            <td><strong>{{ $module->module }}</strong></td>
                            <td>{{ $module->objectifs }}</td>
                                <td>{{ $module->duree }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p>Aucun module trouvé.</p>
            @endif
        </div>
        <div class="card-footer text-end">
        <a href="{{ route('catalogue.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Retour à la liste
        </a>
    </div>
    </div>
    </div>
@endsection


  