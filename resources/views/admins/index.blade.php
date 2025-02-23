@extends('layouts.app')

@section('content')
<h1>Liste des Administrateurs</h1>
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nom d'Utilisateur</th>
            <th>Email</th>
        </tr>
    </thead>
    <tbody>
        @foreach($admins as $admin)
        <tr>
            <td>{{ $admin->id }}</td>
            <td>{{ $admin->nom_utilisateur }}</td>
            <td>{{ $admin->email }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
