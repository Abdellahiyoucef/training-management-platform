@extends('admin.layouts.default')

@section('content')
<!-- Content Wrapper. Contains page content -->
<section class="content-wrapper">
    <!-- Content Header (Page header) -->

    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Formation :{{$formation->title}} </h3>
                    </div>
                    <div class="card-header">
                        <div class="user-block">
                            <b>Titre : {{$formation->title}}</b>
                            <br>
                            @if($formation->type == 'tic')
                            <b> Type: Les Technologies de l’Information et de la Communication et du numérique</b>
                            @elseif($formation->type == 'gestion_entreprise')
                            <b> Type: La création et gestion d’entreprises</b>
                            @elseif($formation->type == 'soft_skills')
                            <b> Type: Développement personnel ou ( Soft-Skills )</b>
                            @else
                            <b> Type: {{ $formation->type }}</b>
                            @endif
                            {{-- <br>
                            <b> Date de publication :</b> {{$formation->published_at}} --}}
                        </div>

                        <div class="card-tools">

                            <ol class="breadcrumb float-sm-right" style="margin-bottom: 0px !important;">

                                @can('edit_formations')
                                <a type="button" href="{{route('formations.edit', $formation->id)}}" class="btn btn-warning"><i class="fas fa-pencil-alt"> </i> </a>
                                @endcan

                            </ol>

                        </div>

                    </div>
                    <!-- /.card-header -->
                    <div class="card-body">
                        <h4>Description</h4>
                        <p style="text-align:justify">{!! $formation->description !!}</p>
                        <br>
                        <h4>Modules</h4>
                        <table class="table ">

                            <thead>
                              <tr>
                                <th scope="col">Module</th>
                                <th scope="col">Objectif</th>
                                <th scope="col">Durée</th>
                              </tr>
                            </thead>
                            <tbody>
                            @foreach ( (json_decode($formation->modules)) as $item )
                              <tr>
                                <td><b>{{ $item->titre}}</b> </td>
                                <td> {!! $item->objectif !!}</td>
                                <td>{{ $item->time }} </td>
                              </tr>
                           @endforeach


                            </tbody>
                          </table>

                    </div>

                </div>



</section>
@endsection




