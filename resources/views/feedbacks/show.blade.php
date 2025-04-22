@extends('adminlte::page')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4 text-center">
        Résultats de l'évaluation de la formation :
        <strong>{{ $planning->formation->nom_formation }}</strong>
    </h2>

<!-- Début de la vérification s'il y a des réponses -->

@php
        $hasResponses = false;
        foreach ($stats as $responses) {
            if (count($responses) > 0) {
                $hasResponses = true;
                break;
            }
        }
    @endphp

<!-- Si des réponses existent, on affiche le contenu -->

    @if($hasResponses)
    <div class="card mb-4">
        <h2 class="card-header bg-dark text-white text-center">
            {{ ucfirst($section) }}
        </h2>
        <div class="card-body">

<!-- On parcourt les questions et leurs réponses -->

    @foreach($stats as $question => $responses)
     @if(count($responses) > 0)  <!-- Vérifier s'il y a des réponses pour la question -->

 <!-- Affichage de la question -->
    <h4 class="mt-3">Question {{ $question }}</h4>
       <table class="table table-bordered">
          <thead class="thead-light">
              <tr>
               <th>Réponse</th>
               <th>Nombre de participants</th>
                </tr>
                  </thead>
                 <tbody>

<!-- Parcours des réponses et affichage du nombre de participants pour chaque réponse -->
           @foreach($responses as $reponse => $count)
                   <tr>
                    <td>{{ $reponse }}</td>
                     <td>{{ $count }}</td>
                    </tr>
               @endforeach
                        </tbody>
                    </table>
                @endif
            @endforeach

     <a href="{{ route('feedbacks.comments', ['planning' => $planning->id, 'section' => $section]) }}" 
        class="btn btn-info btn-sm mt-3"> Afficher les commentaires </a>
        </div>
    </div>

    <!-- Boutons de navigation dans les sections -->
    <div class="mb-3 text-center">
        @foreach($sections as $key => $value)
            <a href="{{ route('feedbacks.show', ['planning' => $planning->id, 'section' => $key]) }}" 
               class="btn btn-{{ $section == $key ? 'primary' : 'secondary' }} m-1">
                {{ ucfirst($key) }}
            </a>
        @endforeach
    </div>

    @else
    <div class="alert alert-warning text-center mt-5">
        Il n'y a pas de réponses pour cette formation.
    </div>
    @endif
</div>
@endsection
