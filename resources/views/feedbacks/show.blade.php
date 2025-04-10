@extends('adminlte::page')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4 text-center">
        Résultats de l'évaluation de la formation :
        <strong>{{ $planning->formation->nom_formation }}</strong>
    </h2>

    <div class="card mb-4">
        <h2 class="card-header bg-dark text-white text-center">
            {{ ucfirst($section) }}
        </h2>
        <div class="card-body">
            @foreach($stats as $question => $responses)
                <h4 class="mt-3">Question {{ $question }}</h4>
                <table class="table table-bordered">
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
            @endforeach
            
<!--  bouton commentaires -->
 <a href="{{ route('feedbacks.comments', ['planning' => $planning->id, 'section' => $section]) }}" 
   class="btn btn-info btn-sm mt-3">
    Afficher les commentaires 
</a>
</div>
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
@endsection
