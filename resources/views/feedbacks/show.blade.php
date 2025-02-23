<!-- @extends('adminlte::page')

@section('content')
<div class="container">
    <h2>Feedbacks pour la formation: {{ $formation->nom }}</h2>
    
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if($feedbacks->isEmpty())
        <p>Aucun feedback trouvé.</p>
    @else
        <table class="table">
            <thead>
                <tr>
                    <th>Nom du Participant</th>
                    <th>Logistique</th>
                    <th>Contenu</th>
                    <th>Animateur</th>
                </tr>
            </thead>
            <tbody>
                @foreach($feedbacks as $feedback)
                <tr>
                    <td>{{ $feedback->nom_participant }}</td>
                    <td>{{ $feedback->logistique_1 }}</td>
                    <td>{{ $feedback->contenu_1 }}</td>
                    <td>{{ $feedback->animateur_1 }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <a href="{{ route('feedbacks.index') }}" class="btn btn-secondary">Retour</a>
</div>
@endsection -->
