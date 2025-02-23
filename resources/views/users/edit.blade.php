@extends('adminlte::page')

@section('title', 'Modifier un utilisateur')

@section('content_header')
    <h1>Modifier un utilisateur</h1>
@endsection

@section('content')
<div class="card">
<div class="card-body">
    <form action="{{ route('users.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="name">Nom</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="password">Mot de passe </label>
            <input type="password" name="password" class="form-control">
        </div>
        <div class="form-group">
    <label for="Roles">Roles:</label>
    <select class="form-select" name="roles[]" multiple>
        <option value="">-- Sélectionner un rôle --</option>
        @foreach($roles as $role)
            <option value="{{ $role->name }}" {{ $user->hasRole($role->name) ? 'selected' : '' }}>
                {{ $role->name }}
            </option>
        @endforeach
    </select>
</div>
        <button type="submit" class="btn btn-primary">Mettre à jour</button>
    </form>
    </div>
    </div>
@endsection
