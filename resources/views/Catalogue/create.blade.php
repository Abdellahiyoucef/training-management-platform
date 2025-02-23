@extends('adminlte::page')

@section('title', 'Create Catalogue Content')

@section('content_header')
    <h1>Create Catalogue Content</h1>
@endsection

@section('content')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('catalogue.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="nom_modul">Module </label>
                    <input type="text" name="nom_modul" id="nom_modul" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea name="description" id="description" class="form-control" rows="5" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Save</button>
            </form>
        </div>
    </div>
@endsection
