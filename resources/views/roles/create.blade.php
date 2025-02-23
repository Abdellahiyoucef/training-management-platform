@extends('adminlte::page')

@section('title', 'Ajouter un Role')

@section('content_header')
    <h1>Ajouter un Role</h1>
@endsection

@section('content')
<div class="card">
<div class="card-header">
    <form action="{{ route('roles.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="name">Name:</label>
            <input type="text" name="name" class="form-control" >
        </div>

        <div class="mt-2">
            <h3>Permissions:</h3>
            @foreach($permissions as $permission)
                <label>
                <input type="checkbox" name="permissions[]"
                 value="{{ $permission->name }}">
                    {{ $permission->name }}
                </label><br/>
            @endforeach
        </div>

        <button type="submit" class="btn btn-primary">save</button>
    </form>
    </div>
    </div>
@endsection
