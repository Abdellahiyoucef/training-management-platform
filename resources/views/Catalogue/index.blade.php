@extends('adminlte::page')

@section('title', 'Catalogue')

@section('content_header')
    <h1>Catalogue</h1>
@endsection

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Catalogue des formations</h3>
            @can('ajouter-catalogue')
                <a href="{{ route('catalogue.create') }}" class="btn btn-dark float-right mx-2">
                    <i class="fas fa-plus-circle"></i> Ajouter contenu de catalogue
                </a>
            @endcan
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Module</th>
                        <th>Description</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($catalogues as $catalogue)
                        <tr>
                            <td>{{ $catalogue->id }}</td>
                            <td>{{ $catalogue->nom_modul }}</td>
                            <td>{{ $catalogue->description }}</td>
                            <td>
                                @can('modifier-catalogue')
                                    <a href="{{ route('catalogue.edit', $catalogue) }}" class="btn btn-warning btn-sm"title="Modifier">
                                        <i class="fas fa-pencil-alt"></i>
                                    </a>
                                @endcan

                                @can('supprimer-catalogue')
                                    <button type="button" class="btn btn-danger btn-sm" title="supprimer"
                                        data-id="{{ route('catalogue.destroy', $catalogue->id) }}" 
                                        onclick="confirmDelete(this)">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                @endcan

                                <a href="{{ route('catalogue.show', $catalogue->id) }}"
                                   class="btn btn-info btn-sm" title="Voir les détails">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Pagination + Résumé -->
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div class="text-muted">
                    Afficher {{ $catalogues->firstItem() }} à {{ $catalogues->lastItem() }} sur {{ $catalogues->total() }} résultats
                </div>
                <div>
                    {{ $catalogues->links() }}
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
                        <p>Voulez-vous vraiment supprimer ce module du catalogue ?</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Fermer</button>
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
<script>
    function confirmDelete(button) {
        document.getElementById('deleteForm').action = button.getAttribute('data-id');
        var deleteModal = new bootstrap.Modal(document.getElementById('deleteConfirmation'));
        deleteModal.show();
    }
</script>
@endsection
