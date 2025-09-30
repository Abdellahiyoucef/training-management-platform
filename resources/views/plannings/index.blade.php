@extends('adminlte::page')

@section('title', 'Plannings')

@section('content_header')
<h5 class="text-muted">Planning des formations </h5>
@endsection

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Planning des formations</h3>
            @can('Ajouter-planning-des-formations')
            <a href="{{ route('plannings.create') }}" class="btn btn-dark float-right mx-2">
                <i class="fas fa-plus-circle"></i> Ajouter un Planning
            </a>
            @endcan

        </div>

        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>code</th>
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
                            <td>{{ $planning->custom_id }}</td>
                            <td>{{ $planning->nom_formateur }}</td>
                            <td>{{ $planning->date_début }}</td>
                            <td>{{ $planning->date_fin }}</td>
                            <td>{{ $planning->lieu_formation }}</td>
                            <td>{{ $planning->formation->nom_formation }}</td>
                            <td>

                            @can('Modifier-planning-des-formations')

                                <!-- Modifier -->
                                <a href="{{ route('plannings.edit', $planning) }}" class="btn btn-warning btn-sm" title="Modifier">
                                    <i class="fas fa-pencil-alt"></i>
                                </a>
                                @endcan


                                @can('Supprimer-planning-des-formations')

                                <!-- Supprimer -->
                                <button type="button" class="btn btn-danger btn-sm" title="Supprimer"
                                    data-id="{{ route('plannings.destroy', $planning) }}"
                                    onclick="confirmDelete(this)">
                                    <i class="fas fa-trash"></i>
                                </button>
                                @endcan

                         @can('Afficher-formulaire')
                                <!-- Créer formulaire -->
                                <a href="{{ route('formulaires.create', ['planning_id' => $planning->id]) }}" class="btn btn-primary btn-sm" title="Créer le lien du formulaire">
                                    <i class="fas fa-link"></i>
                                </a>
                                  @endcan


                                 @can('Afficher-Feedbacks')
                                <!-- Voir Feedbacks -->
                                <a href="{{ route('feedbacks.show', ['planning' => $planning->id, 'section' => 'logistique']) }}" class="btn btn-success btn-sm" title="Voir les feedbacks">
                                    <i class="fas fa-comment"></i>
                                </a>
                               @endcan

                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Pagination si besoin -->
            <div class="d-flex justify-content-between align-items-center mt-3">
    <div class="text-muted">
        Afficher {{ $plannings->firstItem() }} à {{ $plannings->lastItem() }} sur {{ $plannings->total() }} résultats
    </div>
    <div>
        {{ $plannings->links() }}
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

    <!-- Success Notification -->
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

@section('js')
<script>
    function confirmDelete(button) {
        document.getElementById('deleteForm').action = button.getAttribute('data-id');
        var deleteModal = new bootstrap.Modal(document.getElementById('deleteConfirmation'));
        deleteModal.show();
    }
</script>
@endsection
