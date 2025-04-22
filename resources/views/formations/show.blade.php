@extends('adminlte::page')

@section('title', 'Détails de la Formation')

@section('content_header')
<h1 class="mb-3 text-center">Détails de la Formation</h1>
@endsection

@section('content')
<div class="card mx-auto shadow-sm rounded-2" style="max-width: 1000px;">
    <div class="card-header bg-primary text-white">
        <h3 class="card-title mb-0"><i class="fas fa-book"></i> Informations de la Formation</h3>
    </div>

    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-3 font-weight-bold">Nom de la Formation :</div>
            <div class="col-md-9">{{ $formation->nom_formation }}</div>
        </div>
        <div class="row mb-3">
            <div class="col-md-3 font-weight-bold">Période de Formation :</div>
            <div class="col-md-9">{{ $formation->periode_formation }}</div>
        </div>
    </div>

    <div class="card-footer text-end">
        <a href="{{ route('formations.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Retour à la liste
        </a>
    </div>
</div>
@endsection
