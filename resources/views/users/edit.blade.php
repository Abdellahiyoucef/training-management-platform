@extends('adminlte::page')

@section('title', 'Modifier un utilisateur')

@section('content_header')
    <h1 class="text-center">Modifier un utilisateur</h1>
@endsection

@section('content')
<div class="d-flex justify-content-center">
    <div class="card" style="width: 70%;min-height: 450px;">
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
                    <label for="password">Mot de passe</label>
                    <input type="password" name="password" class="form-control">
                </div>
                <div class="form-group">
    <label for="roles">Rôles</label>
    <select name="roles" id="roles" class="form-control" required>
        <option value="" disabled selected>Choisissez un rôle</option>
        @foreach($roles as $role)
            <option value="{{ $role->name }}" 
                {{ old('roles', $user->roles->pluck('name')->first()) == $role->name ? 'selected' : '' }}>
                {{ $role->name }}
            </option>
        @endforeach
    </select>
</div>


                <button type="submit" class="btn btn-dark w-100 mt-4">Mettre à jour</button>
            </form>
        </div>
    </div>
</div>
@endsection
