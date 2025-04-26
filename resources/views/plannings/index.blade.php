@extends('adminlte::page')

@section('title', 'Plannings')

@section('content_header')
    <h1>Plannings</h1>
@endsection

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Planning des formations</h3>

            @can('ajouter-plannings')
                <a href="{{ route('plannings.create') }}" class="btn btn-dark float-right mx-2">
                    <i class="fas fa-plus-circle"></i> Ajouter un Planning
                </a>
            @endcan

            <!-- Formulaire de recherche -->
            <form method="GET" action="{{ route('plannings.index') }}" class="float-right">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Rechercher " value="{{ request('search') }}">
                    <button class="btn btn-primary" type="submit">
                        <i class="fas fa-search"></i> 
                    </button>
                </div>
            </form>
        </div>

        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nom du Formateur</th>
                        <th>Date Début</th>
                        <th>Date Fin</th>
                        <th>Lieu de Formation</th>
                        <th>Formation</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($plannings as $planning)
                        <tr>
                            <td>{{ $planning->id }}</td>
                            <td>{{ $planning->nom_formateur }}</td>
                            <td>{{ $planning->date_début }}</td>
                            <td>{{ $planning->date_fin }}</td>
                            <td>{{ $planning->lieu_formation }}</td>
                            <td>{{ $planning->formation->nom_formation }}</td>
                            <td>
                                @can('modifier-plannings')
                                    <a href="{{ route('plannings.edit', $planning) }}" class="btn btn-warning btn-sm" title="Modifier">
                                        <i class="fas fa-pencil-alt"></i>
                                    </a>
                                @endcan

                                @can('supprimer-plannings')
                                    <button type="button" class="btn btn-danger btn-sm" title="supprimer" onclick="confirmDelete('{{ route('plannings.destroy', $planning->id) }}')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                @endcan

                                <a href="{{ route('plannings.show', $planning->id) }}" class="btn btn-info btn-sm" title="Voir les détails">
                                    <i class="fas fa-eye"></i>
                                </a>

                                @can('Afficher-formulaire')
                                    <a href="{{ route('formulaires.create', ['planning_id' => $planning->id]) }}" class="btn btn-primary btn-sm" title="Créer le lien du formulaire d’évaluation pour la formation">
                                        <i class="fas fa-link"></i>
                                    </a>
                                @endcan

                                <a href="{{ route('feedbacks.show', ['planning' => $planning->id, 'section' => 'logistique']) }}" class="btn btn-success btn-sm" title="Voir les feedbacks">
                                    <i class="fas fa-comment"></i> 
                                </a>
                            </td> 
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Pagination + Résumé -->
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div class="text-muted">
                    Afficher {{ $plannings->firstItem() }} à {{ $plannings->lastItem() }} sur {{ $plannings->total() }} résultats
                </div>
                <div>
                    {{ $plannings->links() }}
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de confirmation de suppression -->
    <div class="modal fade" id="deleteConfirmation" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="deleteForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <div class="modal-header">
                        <h5 class="modal-title">Confirmation</h5>
                    </div>
                    <div class="modal-body">
                        <p>Voulez-vous vraiment supprimer ce planning ?</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-bs-dismiss="modal">Fermer</button>
                        <button type="submit" class="btn btn-danger">Supprimer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('js')
<script>
    function confirmDelete(deleteUrl) {
        document.getElementById('deleteForm').action = deleteUrl;
        var deleteModal = new bootstrap.Modal(document.getElementById('deleteConfirmation'));
        deleteModal.show();
    }

    @if(session('success'))
    document.addEventListener('DOMContentLoaded', function () {
        Swal.fire({
            icon: 'success',
            title: 'Succès',
            text: '{{ session('success') }}',
            confirmButtonText: 'OK',
            confirmButtonColor: '#3085d6'
        });
    });
    @endif
</script>
@endsection
