@extends('adminlte::page')

@section('content')
<h1>Tableau de bord</h1>
</br>
<div class="container-fluid">
    <div class="row gx-2">
        <!-- Statistiques des formations -->
        <div class="col-md-3 col-sm-6 d-flex">
            <div class="small-box bg-danger flex-grow-1">
                <div class="inner">
                    <h3>{{ $formationsCount ?? 'Aucune' }}</h3>
                    <p>Formations</p>
                </div>
                <div class="icon">
                    <i class="fas fa-book"></i>
                </div>
                <a href="{{ route('formations.index') }}" class="small-box-footer">
                    Plus d'informations <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <!-- Statistiques des catalogues -->
        <div class="col-md-3 col-sm-6 d-flex">
            <div class="small-box bg-success flex-grow-1">
                <div class="inner">
                    <h3>{{ $cataloguesCount ?? 'Aucun' }}</h3>
                    <p>Catalogues</p>
                </div>
                <div class="icon">
                    <i class="fas fa-folder-open"></i>
                </div>
                <a href="{{ route('catalogue.index') }}" class="small-box-footer">
                    Plus d'informations <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <!-- Statistiques des plannings -->
        <div class="col-md-3 col-sm-6 d-flex">
            <div class="small-box bg-warning flex-grow-1">
                <div class="inner">
                    <h3>{{ $planningsCount ?? 'Aucun' }}</h3>
                    <p>Plannings</p>
                </div>
                <div class="icon">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <a href="{{ route('plannings.index') }}" class="small-box-footer">
                    Plus d'informations <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <!-- Statistiques des utilisateurs -->

        @can('voir les utilisateurs')
        <div class="col-md-3 col-sm-6 d-flex">
            <div class="small-box bg-info flex-grow-1">
                <div class="inner">
                    <h3>{{ $usersCount }}</h3>
                    <p>Utilisateurs</p>
                </div>
                <div class="icon">
                    <i class="fas fa-users"></i>
                </div>
                <a href="{{ route('users.index') }}" class="small-box-footer">
                    Plus d'information <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>
    </div>
</div>
@endcan
        <!-- Statistiques des role -->



        @foreach(auth()->user()->unreadNotifications as $notification)
    <div class="alert alert-info">
        Nouveau feedback sur la formation : {{ $notification->data['formation'] }}
        <br> Par : {{ $notification->data['participant'] }}
        <br> "{{ $notification->data['commentaire'] }}"
    </div>
@endforeach


@endsection

