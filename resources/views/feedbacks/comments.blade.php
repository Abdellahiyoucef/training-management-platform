@extends('adminlte::page')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4 text-center">
        Commentaires pour la section : <strong>{{ ucfirst($section) }}</strong>
    </h2>

    <div class="card">
        <div class="card-header bg-dark text-white">
            Liste des Commentaires
        </div>
        <div class="card-body">
            @if(count($comments) > 0)
                <table class="table table-bordered">
                    <thead class="thead-light">
                        <tr>
                            <th>Nom du participant</th>
                            <th>Commentaire</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($comments as $comment)
                            <tr>
                                <td>{{ $comment->nom_participant }}</td>
                                <td>{{ $comment->contenu_commentaire }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="text-center">Aucun commentaire pour cette section.</p>
            @endif
        </div>
    </div>

    <div class="text-center mt-3">
        <a href="{{ route('feedbacks.show', ['planning' => $planningId, 'section' => $section]) }}" 
           class="btn btn-secondary">
            Retour
        </a>
    </div>
</div>
@endsection
