@extends('adminlte::page')

@section('content')
<div class="container">
    <h2 class="text-center my-4">Évaluation de la formation</h2>

    <form method="POST" action="{{ route('formulaire.store') }}">
        @csrf

        <!-- Informations de base -->
        <div class="mb-3">
            <label for="nom_participant" class="form-label">Nom du participant</label>
            <input type="text" class="form-control @error('nom_participant') is-invalid @enderror"
                   name="nom_participant" id="nom_participant"
                   placeholder="Entrez votre nom complet" required>
            @error('nom_participant')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Nom de Formation</label>
            <input type="text" class="form-control" value="{{ $planning->formation->nom_formation }}" readonly>
            <input type="hidden" name="planning_id" value="{{ $planning->id }}">
        </div>

        <!-- Sections et questions -->
        @foreach($questions->groupBy('section') as $section => $questionsGroup)
            <div class="card mb-4">
                <h3 class="card-header bg-light fw-bold fs-5">
                    {{ ucfirst($section) }}
                </h3>
                <div class="card-body">
                    @foreach($questionsGroup as $question)
                        <div class="mb-3 pb-3 border-bottom">
                            <label class="form-label">{{ $question->question }}</label>

                            @if($question->id == 9)
                                <input type="text"
                                       name="reponses[{{ $question->id }}][text]"
                                       class="form-control @error('reponses.' . $question->id . '.text') is-invalid @enderror"
                                       placeholder="Votre réponse"
                                       required>
                                @error('reponses.' . $question->id . '.text')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            @else
                                <div class="d-flex justify-content-between flex-wrap">
                                @foreach($question->choix as $choix)
    @php
        $inputId = 'q' . $question->id . '_c' . $choix->id;
    @endphp
    <div class="form-check me-3 mb-2">
        <input class="form-check-input"
               type="radio"
               name="reponses[{{ $question->id }}][choix_id]"
               id="{{ $inputId }}"
               value="{{ $choix->id }}"
               required>
        <label class="form-check-label" for="{{ $inputId }}">
            {{ $choix->text_choix }} 
        </label>
    </div>
@endforeach
                                </div>
                                @error('reponses.' . $question->id . '.choix_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            @endif
                        </div>
                    @endforeach

                    <!-- Commentaire par section -->
                    <div class="mb-3">
                        <label class="form-label">Commentaire :</label>
                        <textarea class="form-control @error('commentaires.' . $section) is-invalid @enderror"
                                  rows="2"
                                  name="commentaires[{{ $section }}]"
                                  placeholder="Ajouter un commentaire..." required></textarea>
                        @error('commentaires.' . $section)
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        @endforeach

        <!-- Bouton Envoyer -->
        <div class="text-center">
            <button type="submit" class="btn btn-dark w-100 mt-4">Envoyer</button>
        </div>
    </form>
</div></br>

@if(session('success'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            Swal.fire({
                icon: 'success',
                title: 'Succès',
                text: '{{ session('success') }}',
                confirmButtonText: 'OK',
                confirmButtonColor: '#3085d6'
            });
        });
    </script>
@endif
@endsection
