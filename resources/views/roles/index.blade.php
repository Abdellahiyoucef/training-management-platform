@extends('adminlte::page')

@section('title', 'Liste des Rôles')

@section('content_header')
    <h5 class="text-muted">Liste des Rôles</h5>
@endsection

@section('content')
    <div class="card">
        <div class="card-header">
         <h3 class="card-title">Rôles des utilisateurs</h3>
            @can('ajouter-role')
                <a href="{{ route('roles.create') }}" class="btn btn-dark float-right mx-2">
                    <i class="fas fa-plus-circle"></i> Ajouter un Rôle
                </a>
            @endcan
        </div>

        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>id</th>
                        <th>Nom</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($roles as $role)
                        <tr>
                            <td>{{ $role->id }}</td>
                            <td>{{ $role->name }}</td>
                            <td>
                                @can('modifier-role')
                                    <a href="{{ route('roles.edit', $role->id) }}" class="btn btn-warning btn-sm"title="Modifier">
                                        <i class="fas fa-pencil-alt"></i>
                                    </a>
                                @endcan

                                @can('supprimer-role')
                                    <button type="button" class="btn btn-danger btn-sm" title="supprimer"
                                        data-id="{{ route('roles.destroy', $role->id) }}"
                                        onclick="confirmDelete(this)">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                @endcan

                                <a href="{{ route('roles.show', $role->id) }}" class="btn btn-info btn-sm">
                                    <i class="fas fa-eye fa-xs"></i>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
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
                        <p>Voulez-vous vraiment supprimer ce rôle ?</p>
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
@endsection
