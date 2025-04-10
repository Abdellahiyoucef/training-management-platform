@extends('adminlte::page')

@section('title', 'Ajouter un Rôle')

@section('content_header')
    <h1 class="text-center">Ajout d'un nouveau rôle</h1>
@endsection

@section('content')
<div class="d-flex justify-content-center">
    <div class="card" style="width: 85%; min-height: 400px;">
        <div class="card-body">
            <form action="{{ route('roles.store') }}" method="POST">
                @csrf

                <!-- Nom du Rôle -->
                <div class="mb-4">
                    <label for="name" class="form-label fw-bold">Nom du rôle :</label>
                    <input type="text" name="name" class="form-control" placeholder="Entrez le nom du rôle" required>
                </div>

                <div class="mt-4">
                    <h4 class="fw-bold">Permissions :</h4>
                    <div class="card shadow-sm p-3 mt-3" style="background-color: #DDE8FF; min-height: 150px;">
                        <div class="row row-cols-md-5 g-2 mt-2">
                            @foreach($permissions as $permission)
                                <div class="col">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" 
                                               name="permissions[]" value="{{ $permission->name }}" 
                                               id="perm-{{ $permission->id }}">
                                        <label class="form-check-label" for="perm-{{ $permission->id }}">
                                            {{ $permission->name }}
                                        </label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Bouton d'enregistrement -->
                <div class="mt-4">
                    <button type="submit" class="btn btn-dark w-100 mt-4">Enregistrer</button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
