@extends('adminlte::page')

@section('title', 'Liste des Role')

@section('content_header')
    <h1>Role</h1>
@endsection

@section('content')
<div class="card">
<div class="card-header">

@can('ajouter-role')
    <a href="{{ route('roles.create') }}" class="btn btn-primary">Ajouter un Role</a>    <br><br>
    @endcan

    </div>
    
    <table class="table table-bordered"> 
         
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($roles as $role)
                <tr>
                    <td>{{ $role->id }}</td>
                    <td>{{ $role->name }}</td>
                    <td>
                    <form action="{{ route('roles.destroy', $role->id) }}" method="POST" style="display:inline-block;">
                    @can('modifier-role')
                    <a href="{{ route('roles.edit', $role->id) }}" class="btn btn-warning btn-sm">Modifier</a>
                    @endcan

                    @can('supprimer-role')
                        @csrf
                        @method('DELETE')
                     <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet Role ?')">Supprimer</button>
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
