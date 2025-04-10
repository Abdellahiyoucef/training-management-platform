@extends('adminlte::page')

@section('title', 'Ajouter un utilisateur')

@section('content_header')
    <h1 class="text-center">Ajouter un utilisateur</h1>
@endsection

@section('content')
<div class="d-flex justify-content-center">
    <div class="card" style="width: 70%; min-height: 400px;">
        <div class="card-body p-4">
            <form action="{{ route('users.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="name">Nom:</label>
                    <input type="text" name="name" class="form-control" placeholder="Entrez le nom" required>
                </div>
                
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" name="email" class="form-control" placeholder="Entrez l'email" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Mot de passe:</label>
                    <input type="password" name="password" class="form-control" placeholder="Entrez le mot de passe" required>
                </div>
                
                <div class="form-group">
    <label for="roles">Rôles</label>
    <select name="roles[]" id="roles" class="form-control" required>
        <option value="" disabled selected>-- Sélectionner un rôle --</option>
        @foreach($roles as $role)
            <option value="{{ $role->name }}" 
                {{ in_array($role->name, old('roles', [])) ? 'selected' : '' }}>
                {{ $role->name }}
            </option>
        @endforeach
    </select>
</div>


                <button type="submit" class="btn btn-dark w-100 mt-4">Enregistrer</button>
            </form>
        </div>
    </div>
</div>
@endsection
