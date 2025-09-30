@extends('adminlte::page')

@section('title', 'Liste des utilisateurs')

@section('content_header')
    <h5 class="text-muted">Liste des utilisateurs</h5>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
       <h3 class="card-title">Liste des utilisateurs</h3>
        @can('ajouter-utilisateur')
            <a href="{{ route('users.create') }}" class="btn btn-dark float-right mx-2">
                <i class="fas fa-plus-circle"></i> Ajouter un utilisateur
            </a>
        @endcan
    </div>
    <div class="card-body">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>code</th>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Rôle</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                    <tr>
                        <td>{{ $user->custom_id}}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>
                            @foreach($user->getRoleNames() as $role)
                                <span class="badge bg-success">{{ $role }}</span>
                            @endforeach
                        </td>
                        <td>
                            @can('modifier-utilisateur')
                                <a href="{{ route('users.edit', $user->id) }}" class="btn btn-warning btn-sm" title="Modifier">
                                    <i class="fas fa-pencil-alt"></i>
                                </a>
                            @endcan

                            @can('supprimer-utilisateur')
                                <button type="button" class="btn btn-danger btn-sm"title="supprimer"
                                 onclick="confirmDelete('{{ route('users.destroy', $user->id) }}')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            @endcan

    <a href="{{ route('users.show', $user->id) }}" class="btn btn-info btn-sm" title="Voir">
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
                    Afficher {{ $users->firstItem() }} à {{ $users->lastItem() }} sur {{ $users->total() }} résultats
                </div>
                <div>
                    {{ $users->links() }}
        </div>
    </div>
</div>

<!-- Modal de confirmation de suppression -->
<div class="modal fade" id="deleteConfirmation" aria-hidden="true" style="display: none;">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="deleteForm" method="POST">
        @csrf
        @method('DELETE')
        <div class="modal-header">
          <h5 class="modal-title" id="deleteConfirmationLabel">Confirmation</h5>
        </div>
        <div class="modal-body">
          <p>Est ce que vous voulez supprimer cet utilisateur ?</p>
        <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Fermer</button>
        <button type="submit" class="btn btn-danger">Supprimer</button>
        </div>
      </form>
    </div>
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
</script>
@endsection
