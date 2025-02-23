@extends('adminlte::page')

@section('title', 'Liste des utilisateurs')

@section('content_header')
    <h1>Liste des utilisateurs</h1>
@endsection

@section('content')
<div class="card">
<div class="card-header">
@can('ajouter-utilisateur')
    <a href="{{ route('users.create') }}" class="btn btn-primary">Ajouter un utilisateur</a> <br><br>
    @endcan

    </div>
    <div class="card-body">
    <table class="table "> 
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $user)
                <tr>
                    <td>{{ $user->id }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        @foreach($user->getRoleNames() as $role)
                            <button class="btn btn-success btn-sm">{{ $role }}</button>
                        @endforeach
                    </td>
                    <td>
                        <form action="{{ route('users.destroy', $user->id) }}" method="POST" style="display:inline-block;">
                        @can('modifier-utilisateur')
                         <a href="{{ route('users.edit', $user->id) }}" class="btn btn-warning btn-sm">Modifier</a>
                         @endcan

                         @can('supprimer-utilisateur')
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ?')">Supprimer</button>
                        </form>
                        @endcan
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    </div>
    </div>
@endsection
