@extends('adminlte::page')

@section('title', '| Modifier un Role')

@section('content_header')
    <h1>Modifier un Role</h1>
@endsection

@section('content')
<div class="card">
<div class="card-header">
    <form action="{{ route('roles.update', $role->id) }}" method="POST">
        @csrf
        @method('PUT') 
        <div class="form-group">
            <label for="name">Name:</label>
            <input type="text" name="name" class="form-control" value="{{ $role->name }}" required>
        </div>

        <div class="mt-2">
            <h3>Permissions:</h3>
            @foreach($permissions as $permission)
                <label>
                    <input type="checkbox" name="permissions[]" value="{{ $permission->name }}"
                        {{ $role->permissions->contains('name', $permission->name) ? 'checked' : '' }}>
                    {{ $permission->name }}
                </label><br/>
            @endforeach
        </div>

        <button type="submit" class="btn btn-primary">Mettre à jour</button>
    </form>
    </div>
    </div>
@endsection
