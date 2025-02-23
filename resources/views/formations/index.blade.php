@extends('adminlte::page')

@section('title', 'Formations')

@section('content_header')
    <h1>Liste des Formations</h1>
@endsection

@section('content')
    <div class="card">
        <div class="card-header">
        @can('ajouter-formation') 
            <a href="{{ route('formations.create') }}" class="btn btn-primary">Ajouter Formation</a>
            @endcan

        </div>
        <div class="card-body">
            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Period</th>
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
                                <a href="{{ route('formations.edit', $formation) }}" class="btn btn-warning btn-sm">Modifier</a>

                                @endcan

                                @can('supprimer-formation')

                                <form action="{{ route('formations.destroy', $formation) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet Formation ?')">Supprimer</button>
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
