@extends('adminlte::page')

@section('content')
<div class="container mt-5">

    <h2 class="mb-4 text-center">
        Résultats de l'évaluation de la formation :
        <strong class="mt-4 text-danger">{{ $planning->formation->nom_formation }}</strong>
    </h2>

<!-- Vérifier les réponses -->
     @php
        $hasResponses = false;
        foreach ($stats as $responses) {
            if (count($responses) > 0) {
                $hasResponses = true;
                break;
            }
        }
    @endphp

    @if($hasResponses)

<!-- Afficher la section actuelle -->
     <div class="card mb-4">
        <h2 class="card-header text-white bg-primary text-center">
            {{ ucfirst($section) }}
        </h2>
        <div class="card-body">

            @foreach($stats as $question => $responses)
                @if(count($responses) > 0)

                    <h4 class="mt-4 text-primary">{{ $question }}</h4>

                    <div class="d-flex justify-content-between align-items-center">
                        <table class="table table-bordered flex-fill">
                            <thead class="thead-light">
                                <tr>
                                    <th>Réponse</th>
                                    <th>Nombre de participants</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($responses as $reponse => $count)
                                    <tr>
                                        <td>{{ $reponse }}</td>
                                        <td>{{ $count }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                    </div>
                    <hr>

                @endif
            @endforeach

<!-- Bouton Afficher les commentaires -->
             <div class="text-center mt-4">
                <a href="{{ route('feedbacks.comments', ['planning' => $planning->id, 'section' => $section]) }}" 
                   class="btn btn-outline-dark">
                    <i class="fas fa-comments mr-1"></i> Afficher les commentaires
                </a>
            </div>

        </div>
    </div>

<!-- Onglets de section -->
     <div class="mb-3">
        <ul class="nav nav-tabs justify-content-center">
            @foreach($sections as $key => $value)
                <li class="nav-item">
                    <a href="{{ route('feedbacks.show', ['planning' => $planning->id, 'section' => $key]) }}" 
                       class="nav-link {{ $section == $key ? 'active' : '' }}">
                        {{ ucfirst($key) }}
                    </a>
                </li>
            @endforeach
        </ul>
    </div>

    @else
<!-- Message Aucune réponse -->
     <div class="alert alert-warning text-center mt-5">
        Il n'y a pas de réponses pour cette formation.
    </div>
    @endif

</div>



@endsection
