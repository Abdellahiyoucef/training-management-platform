@extends('adminlte::page')

@section('title', 'Détails du Planning')

@section('content_header')
<h1 class="mb-3 text-center">Détails du Planning</h1>
@endsection

@section('content')
<div class="card mx-auto shadow-sm rounded-2" style="max-width: 1000px;">
    <div class="card-header bg-primary text-white">
        <h3 class="card-title mb-0"><i class="fas fa-calendar"></i> Informations du Planning</h3>
    </div>

    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-3 font-weight-bold">Nom du Formateur :</div>
            <div class="col-md-9">{{ $planning->nom_formateur }}</div>
        </div>
        <div class="row mb-3">
            <div class="col-md-3 font-weight-bold">Date Début :</div>
            <div class="col-md-9">{{ \Carbon\Carbon::parse($planning->date_début)->format('d M Y') }}</div>
        </div>
        <div class="row mb-3">
            <div class="col-md-3 font-weight-bold">Date Fin :</div>
            <div class="col-md-9">{{ \Carbon\Carbon::parse($planning->date_fin)->format('d M Y') }}</div>
        </div>
        <div class="row mb-3">
            <div class="col-md-3 font-weight-bold">Lieu de Formation :</div>
            <div class="col-md-9">{{ $planning->lieu_formation }}</div>
        </div>
        <div class="row mb-3">
            <div class="col-md-3 font-weight-bold">Formation :</div>
            <div class="col-md-9">{{ $planning->formation->nom_formation }}</div>
        </div>
    </div>

    <div class="card-footer text-end">
        <a href="{{ route('plannings.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Retour à la liste
        </a>
    </div>
</div>
@endsection
