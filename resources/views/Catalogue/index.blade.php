@extends('adminlte::page')

@section('title', 'Catalogue')

@section('content_header')
    <h1>Catalogue</h1>
@endsection

@section('content')
    <div class="card">
        <div class="card-header">
            <a href="{{ route('catalogue.create') }}" class="btn btn-primary">Ajouter contenu de catalogue</a>

        </div>
        <div class="card-body">
            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Module </th>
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

                           <a href="{{ route('catalogue.edit', $catalogue) }}" class="btn btn-warning btn-sm">Modifier</a>

                           <form action="{{ route('catalogue.destroy', $catalogue) }}" method="POST" style="display:inline;">
                            @csrf
                          @method('DELETE')
                       <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet catalogue ?')">Supprimer</button>
                        </form>
                                
                </td>
               </tr>
             @endforeach
            </tbody>
          </table>
        </div>
    </div>
@endsection
