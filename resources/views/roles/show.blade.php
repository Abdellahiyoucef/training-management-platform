@extends('adminlte::page')

@section('title', 'Détails du Rôle')

@section('content_header')
    <h1 class="text-center">Détails du Rôle</h1>
@endsection

@section('content')
<div class="d-flex justify-content-center">
    <div class="card" style="width: 75%; min-height: 300px;">
        <div class="card-body">
            <h3 class="fw-bold">Nom du rôle :</h3>
            <p class="fs-5">{{ $role->name }}</p>
            <h4 class="fw-bold mt-4">Permissions du rôle :</h4>
<div class="card shadow-sm p-3 mt-3" >
    @if($role->permissions->isEmpty())
        <p class="text-muted">Aucune permission assignée.</p>
    @else
        <div class="row">
            @foreach($role->permissions as $permission)
                <div class="col-md-3 mb-2">
                <div class="p-2 text-center text-white fw-bold rounded" style="background-color:rgb(10, 114, 194);">
                {{ $permission->name }}
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>


            <div class="mt-2">
                <a href="{{ route('roles.index') }}" class="btn btn-dark w-100 mt-4">Retour</a>
            </div>
        </div>
    </div>
</div>
@endsection
