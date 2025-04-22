@extends('adminlte::page')

@section('title', 'Détails du Module')

@section('content_header')
<h1 class="mb-3 text-center">Détails du Module</h1>
@endsection

@section('content')
<div class="card mx-auto shadow-sm rounded-2" style="max-width: 1000px;">
    <div class="card-header bg-primary text-white">
        <h3 class="card-title mb-0"><i class="fas fa-puzzle-piece"></i> Informations du Module</h3>
    </div>

    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-3 font-weight-bold">Nom du module :</div>
            <div class="col-md-9">{{ $catalogue->nom_modul}}</div>
        </div></br>
        <div class="row mb-3">
            <div class="col-md-3 font-weight-bold">Description :</div>
            <div class="col-md-9">{{ $catalogue->description }}</div>
        </div>
    </div>

    <div class="card-footer text-end">
        <a href="{{ route('catalogue.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Retour à la liste
        </a>
    </div>
</div>
@endsection
