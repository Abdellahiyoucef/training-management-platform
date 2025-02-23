@extends('adminlte::page')

@section('content')
<div class="container">
    <h2 class="mb-4">Résultats des Formulaires de Feedback</h2>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Participant</th>
                <th>Formation</th>
                <th>Question</th>
                <th>Réponse</th>
                <th>Commentaire</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($feedbacks as $feedback)
                <tr>
                    <td>{{ $feedback->id }}</td>
                    <td>{{ $feedback->nom_participant }}</td>
                    <td>{{ $feedback->planning->formation->nom_formation }}</td>
                    <td>{{ $feedback->question->question }}</td>
                    <td>{{ $feedback->choix->text_choix ?? 'N/A' }}</td>
                    <td>{{ $feedback->commentaire }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection