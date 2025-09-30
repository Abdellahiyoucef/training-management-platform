@extends('adminlte::page')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4 text-center">
        Commentaires pour la section : <strong class="mt-4 text-primary">{{ ucfirst($section) }}</strong>
    </h2>

    <div class="card shadow-lg">
    <div class="card-header bg-primary text-white">
    Liste des Commentaires
        </div>
        <div class="card-body">
            @if($commentaires && $commentaires->count() > 0)
            <table class="table table-bordered">
                <thead class="thead-light">
                    <tr>
                        <th>Nom du participant</th>
                        <th>Commentaire</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($commentaires->unique(fn ($item) => $item->nom_participant . '_' . $item->commentaire) as $formulaire)
                        @if ($formulaire->commentaire)
                            <tr>
                                <td>{{ $formulaire->nom_participant }}</td>
                                <td>{{ $formulaire->commentaire }}</td>
                            </tr>
                        @endif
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
           class="btn btn-secondary shadow">
            Retour
        </a>
    </div>
</div>
@endsection
