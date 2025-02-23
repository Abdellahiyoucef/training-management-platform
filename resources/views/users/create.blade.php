@extends('adminlte::page')

@section('title', 'Ajouter un utilisateur')

@section('content_header')
    <h1>Ajouter un utilisateur</h1>
@endsection

@section('content')
<div class="card">
<div class="card-body">
    <form action="{{ route('users.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="name">Name:</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="password">Mot de passe:</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <div class="form-group">
    <label for="Roles">Roles:</label>
    <select class="form-select" name="roles[]" multiple>
        <option value="">-- Sélectionner un rôle --</option>
        @foreach($roles as $role)
            <option value="{{ $role->name }}">{{ $role->name }}</option>
        @endforeach
    </select>
</div>

        <button type="submit" class="btn btn-primary">Save</button>
        </form>
       </div>
    </div>
@endsection
