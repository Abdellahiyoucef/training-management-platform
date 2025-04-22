@extends('adminlte::page')

@section('title', "Détails de l'utilisateur")

@section('content_header')
<h1 class="mb-3 text-center">Détails de l'utilisateur</h1>
@endsection

@section('content')
<div class="card mx-auto shadow-sm rounded-2" style="max-width: 1000px;">
    <div class="card-header bg-primary text-white">
        <h3 class="card-title mb-0"><i class="fas fa-user"></i> Informations personnelles</h3>
    </div>

    <div class="card-body">
       
        <div class="row mb-3">
            <div class="col-md-3 font-weight-bold">Nom :</div>
            <div class="col-md-9">{{ $user->name }}</div>
        </div>
        <div class="row mb-3">
            <div class="col-md-3 font-weight-bold">Email :</div>
            <div class="col-md-9">{{ $user->email }}</div>
        </div>
        <div class="row mb-3">
            <div class="col-md-3 font-weight-bold">Rôles :</div>
            <div class="col-md-9">
                @forelse($user->getRoleNames() as $role)
                    <span class="badge bg-success">{{ $role }}</span>
                @empty
                    <span class="text-muted">Aucun rôle assigné</span>
                @endforelse
            </div>
        </div>
    </div>

    <div class="card-footer text-end">
        <a href="{{ route('users.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Retour à la liste
        </a>
    </div>
</div>
@endsection
