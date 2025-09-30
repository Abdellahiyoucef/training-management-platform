@extends('adminlte::page')

@section('content')
<div class="container mt-5">

    <h2 class="mb-4 text-center">
        Résultats de l'évaluation de la formation :
        <strong class="text-primary">{{ $planning->formation->nom_formation }}</strong>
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
    <!-- Résumé global sous forme de graphique -->
    <div class="card mb-4 border-light shadow-lg">
    <div class="card-header bg-primary text-white text-center">
        Résultats globaux - {{ ucfirst($sections[$section]) }}
    </div>
    <div class="card-body">
<canvas id="{{ $section }}Chart" width="20" height="250"></canvas>
    </div>
</div>


    
    
    <!-- Afficher la section actuelle -->
    <div class="card mb-4 border-light shadow-lg">
        <h3 class="card-header bg-primary text-white text-center rounded-top">
            {{ ucfirst($section) }}
        </h3>
        <div class="card-body">
        @foreach($stats as $question => $responses)
    @if(count($responses) > 0)
        <div class="table-responsive mb-4">
            <table class="table table-bordered table-sm">
                <thead>
                    <tr>
                        <th colspan="2" class="bg-light font-weight-bold">
                            {{ $question }}
                        </th>
                    </tr>
                    <tr class="thead-light">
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
                   class="btn btn-outline-primary rounded-pill">
                    <i class="fas fa-comments mr-1"></i> Afficher les commentaires
                </a>
            </div>

        </div>
    </div>

    <!-- Onglets de section -->
    <div class="mb-3">
        <ul class="nav nav-pills justify-content-center">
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

<!-- Script Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const globalStatsPerSection = @json($globalStatsPerSection);
    const currentSection = "{{ $section }}";

    if (globalStatsPerSection[currentSection]) {
        const stats = globalStatsPerSection[currentSection];
        const labels = Object.keys(stats);
        const data = Object.values(stats);

        const canvasId = `${currentSection}Chart`;
        const canvasElement = document.getElementById(canvasId);

        if (canvasElement) {
            const ctx = canvasElement.getContext('2d');
            new Chart(ctx, {
                type: 'pie',
                data: {
                    labels: labels,
                    datasets: [{
                        label: `Réponses pour ${currentSection}`,
                        data: data,
                        backgroundColor: [
                            '#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b', '#858796'
                        ],
                        borderColor: '#ffffff',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,  
                    maintainAspectRatio: false,  
                    plugins: {
                        legend: { display: true }, 
                        tooltip: { 
                            callbacks: {
                                label: function(tooltipItem) {
                                }
                            }
                        }
                    },
                  
                }
            });
        }
    }
</script>


@endsection
