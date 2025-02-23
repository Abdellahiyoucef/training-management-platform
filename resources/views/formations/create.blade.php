@extends('adminlte::page')

@section('title', 'Ajouter Formation')

@section('content_header')
    <h1>Ajouter Formation</h1>
@endsection

@section('content')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('formations.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="nom_formation">Formation Name</label>
                    <input type="text" name="nom_formation" id="nom_formation" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="periode_formation">Period</label>
                    <input type="text" name="periode_formation" id="periode_formation" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary">Save</button>
            </form>
        </div>
    </div>
@endsection
