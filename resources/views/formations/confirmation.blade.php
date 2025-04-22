@extends('adminlte::page')

@section('title', 'Confirmation d\'inscription')

@section('content')
<div class="d-flex justify-content-center align-items-center" style="min-height: 80vh;">
    <div class="card shadow rounded w-75 text-center"> 
        <div class="card-body">
            <h2 >Confirmer l'inscription</h2></br>
            <h5 class="fs-5">
                Souhaitez-vous vous inscrire à la formation :
                <strong class="text-danger">{{ $formation->nom_formation }}</strong> ?
                </h5>

                <form method="POST" action="{{ route('inscriptions.store', $formation) }}">
                @csrf
                <div class="d-flex justify-content-center gap-5 mt-4">
                <button type="submit" class="btn btn-success px-4">
                        <i class="fas fa-check-circle"></i> Oui, je confirme
                    </button>
                    <a href="{{ route('formations.index') }}" class="btn btn-secondary mx-4">
                        <i class="fas fa-arrow-left"></i> Non, retour
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
