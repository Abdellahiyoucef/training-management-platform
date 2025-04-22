@extends('adminlte::page')

@section('title', 'Détails du Rôle')

@section('content_header')
    <h1 class="mb-3 text-center">Détails du Rôle</h1>
@endsection

@section('content')
<div class="card mx-auto shadow-sm rounded-2" style="max-width: 1000px;">
    <div class="card-header bg-primary text-white">
        <h3 class="card-title mb-0"><i class="fas fa-user-shield"></i> Informations du rôle</h3>
    </div>

    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-3 font-weight-bold">Nom du rôle :</div>
            <div class="col-md-9">{{ $role->name }}</div>
        </div>

        <div class="row mb-3">
            <div class="col-md-3 font-weight-bold">Permissions :</div>
            <div class="col-md-9">
                @if($role->permissions->isEmpty())
                    <span class="text-muted">Aucune permission assignée.</span>
                @else
                    @foreach($role->permissions as $permission)
                        <span class="badge bg-secondary">{{ $permission->name }}</span>
                    @endforeach
                @endif
            </div>
        </div>
    </div>

    <div class="card-footer text-end">
        <a href="{{ route('roles.index') }}" class="btn btn-dark">
            <i class="fas fa-arrow-left"></i> Retour à la liste
        </a>
    </div>
</div>
@endsection
