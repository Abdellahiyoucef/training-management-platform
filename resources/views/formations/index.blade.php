@extends('adminlte::page')

@section('title', 'Formations')

@section('content_header')
    <h1>Liste des Formations</h1>
@endsection

@section('content')

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Formations</h3>
            @can('ajouter-formation') 
                <a href="{{ route('formations.create') }}" class="btn btn-dark float-right mx-2">
                    <i class="fas fa-plus-circle"></i> Ajouter Formation
                </a>
            @endcan
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nom</th>
                        <th>Période</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($formations as $formation)
                        <tr>
                            <td>{{ $formation->id }}</td>
                            <td>{{ $formation->nom_formation }}</td>
                            <td>{{ $formation->periode_formation }}</td>
                            <td>
                                @can('modifier-formation')
                                    <a href="{{ route('formations.edit', $formation) }}" class="btn btn-warning btn-sm" title="Modifier">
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

                                <a href="{{ route('formations.show', $formation->id) }}"
                                   class="btn btn-info btn-sm" title="Voir les détails">
                                   <i class="fas fa-eye"></i>
                                </a>

                                <a href="{{ route('inscriptions.inscrire', $formation) }}" class="btn btn-success btn-sm mx-2"
                                   title="S'inscrire">S'inscrire</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- ✅ Affichage du texte "Afficher 1 à 3 sur 3 résultats" -->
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
                        <p>Voulez-vous vraiment supprimer cette formation ?</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Fermer</button>
                        <button type="submit" class="btn btn-danger">Supprimer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

@section('js')
<script>
    function confirmDelete(button) {
        document.getElementById('deleteForm').action = button.getAttribute('data-id');
        var deleteModal = new bootstrap.Modal(document.getElementById('deleteConfirmation'));
        deleteModal.show();
    }
</script>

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
