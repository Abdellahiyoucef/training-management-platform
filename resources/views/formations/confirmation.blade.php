@extends('adminlte::page')

@section('title', 'Confirmation d\'inscription')

@section('content')
@php
    use App\Models\Inscription;
    $placesRestantes = max(0, 10 - Inscription::where('formation_id', $formation->id)->count());
@endphp

<div class="d-flex justify-content-center align-items-center" style="min-height: 80vh;">
    <div class="card shadow rounded w-75 text-center"> 
        <div class="card-body">
            <h2>Confirmer l'inscription</h2>
            <br>
            <h5 class="fs-5">
                Souhaitez-vous vous inscrire à la formation :
                <strong class="text-danger">{{ $formation->nom_formation }}</strong> ?
            </h5>

            <p class="mt-3">Nombre de places restantes : 
                <strong class="{{ $placesRestantes > 0 ? 'text-success' : 'text-danger' }}">{{ $placesRestantes }}</strong>
            </p>

            <form id="inscriptionForm" method="POST" action="{{ route('inscriptions.store', $formation) }}">
                @csrf
                <div class="d-flex justify-content-center gap-5 mt-4">
                    @if($placesRestantes > 0)
                        <button type="submit" class="btn btn-success px-4">
                            <i class="fas fa-check-circle"></i> Oui, je confirme
                        </button>
                    @else
                        <button type="button" class="btn btn-danger px-4" disabled>
                            <i class="fas fa-ban"></i> Aucune place disponible
                        </button>
                    @endif

                    <a href="{{ route('formations.index') }}" class="btn btn-secondary mx-4">
                        <i class="fas fa-arrow-left"></i> Non, retour
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- SweetAlert - Success --}}
@if(session('success'))
<script>
    document.addEventListener('DOMContentLoaded', function () {
        Swal.fire({
            icon: 'success',
            title: 'Succès',
            text: '{{ session('success') }}',
            confirmButtonText: 'OK',
            confirmButtonColor: '#3085d6'
        });
    });
</script>
@endif

{{-- SweetAlert - Error --}}
@if(session('error'))
<script>
    document.addEventListener('DOMContentLoaded', function () {
        Swal.fire({
            icon: 'error',
            title: 'Erreur',
            text: '{{ session('error') }}',
            confirmButtonText: 'OK',
            confirmButtonColor: '#d33'
        });
    });
</script>
@endif
@endsection