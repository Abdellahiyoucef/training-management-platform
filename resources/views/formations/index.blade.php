@extends('adminlte::page')

@section('title', 'Liste des Formations')

@section('content_header')
    <h1>Liste des Formations</h1>
@endsection

@section('content')

    <div class="card">
        <div class="card-header">
        @can('ajouter-formation')
            <h3 class="card-title">Formations</h3>
            <a href="{{ route('formations.create') }}" class="btn btn-dark float-right mx-2">
                <i class="fas fa-plus-circle"></i> Ajouter Formation
            </a>
        @endcan
        </div>

        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Nom de la formation</th>
                        <th>Période de la formation</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($formations as $formation)
                        <tr>
                            <td>{{ $formation->custom_id }}</td>
                            <td>{{ $formation->nom_formation }}</td>
                            <td>{{ $formation->periode_formation }}</td>
                            <td>
                                <a href="{{ route('formations.show', $formation->id) }}" class="btn btn-info btn-sm" title="Voir les détails">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @can('modifier-formation')
                                <a href="{{ route('formations.edit', $formation->id) }}" class="btn btn-warning btn-sm" title="Modifier">
                                    <i class="fas fa-pencil-alt"></i>
                                </a>
                                @endcan
                                @can('supprimer-formation')
                                <button type="button" class="btn btn-danger btn-sm" title="Supprimer"
                                        data-id="{{ route('formations.destroy', $formation->id) }}"
                                        onclick="confirmDelete(this)">
                                    <i class="fas fa-trash"></i>
                                </button>
                                @endcan

                                @php
                                    $isInscrit = $formation->inscriptions->where('user_id', auth()->id())->isNotEmpty();
                                @endphp

                                @if ($isInscrit)
                                    <form action="{{ route('inscriptions.destroy', $formation) }}" method="POST" class="d-inline annuler-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm annuler-btn">
                                            <i class="fas fa-times-circle"></i> Annuler l'inscription
                                        </button>
                                    </form>
                                @else
                                    <a href="{{ route('inscriptions.inscrire', $formation) }}" class="btn btn-success btn-sm mx-2" title="S'inscrire">
                                        <i class="fas fa-check-circle"></i> S'inscrire
                                    </a>
                                @endif

                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="d-flex justify-content-between align-items-center mt-3">
                <div class="text-muted">
                    Afficher {{ $formations->firstItem() }} à {{ $formations->lastItem() }} sur {{ $formations->total() }} résultats
                </div>
                <div>
                    {{ $formations->links() }}
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de confirmation de suppression -->
    <div class="modal fade" id="deleteConfirmation" aria-hidden="true" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="deleteForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <div class="modal-header">
                        <h5 class="modal-title">Confirmation</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                    </div>
                    <div class="modal-body">
                        <p>Voulez-vous vraiment supprimer cette formation ?</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                        <button type="submit" class="btn btn-danger">Supprimer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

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
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function confirmDelete(button) {
        document.getElementById('deleteForm').action = button.getAttribute('data-id');
        var deleteModal = new bootstrap.Modal(document.getElementById('deleteConfirmation'));
        deleteModal.show();
    }

    document.addEventListener('DOMContentLoaded', function () {
        const annulerForms = document.querySelectorAll('.annuler-form');

        annulerForms.forEach(form => {
            form.addEventListener('submit', function (e) {
                e.preventDefault();

                Swal.fire({
                    title: 'Confirmation',
                    text: "Voulez-vous vraiment annuler votre inscription ?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Oui, annuler',
                    cancelButtonText: 'Non'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    });
</script>
@endsection
