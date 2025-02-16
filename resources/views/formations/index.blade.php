@extends('admin.layouts.default')

@section('content')

<!-- Main content -->
<section class="content-wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Formations</h3>
                        @canany(['create_formations'])
                        <a class="btn btn-outline-dark float-right" href="{{ route('formations.create') }}"> 
                            ajouter une formation </a>
                        @endcanany
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Titre</th>
                                    <th>Type</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($formations as $item)
                                <tr>
                                    <td>{{$item->title}}</td>
                                    @if($item->type == 'tic')
                                    <td>Les Technologies de l’Information et de la Communication et du numérique</td>
                                    @elseif($item->type == 'gestion_entreprise')
                                    <td>La création et gestion d’entreprises</td>
                                    @elseif($item->type == 'soft_skills')
                                    <td>Développement personnel ou ( Soft-Skills )</td>
                                    @else
                                    <td>{{ $item->type }}</td>
                                    @endif
                                    <td>
                                        <div class="btn-group">
                                            @can('access_formations')
                                            <a type="button" href="{{route('formations.show', $item->id)}}"
                                                class="btn btn-info"><i class="fas fa-eye"> </i> </a>
                                            @endcan
                                            @can('edit_formations')
                                            <a type="button" href="{{route('formations.edit', $item->id)}}"
                                                class="btn btn-warning"><i class="fas fa-pencil-alt"> </i> </a>
                                            @endcan
                                            {{-- <a type="button" href="" class="btn btn-danger"><i class="fas fa-trash">
                                                </i> </a> --}}
                                            @can('delete_formations')
                                            <a type="button" href="#" data-toggle="modal"
                                                data-target="#deleteConfirmation" data-id="{{ $item->id }}"
                                                class="btn btn-danger"><i class="fas fa-trash"> </i> </a>
                                            @endcan

                                        </div>
                                    </td>

                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <!-- /.card-body -->
                    <div class="text-center" style="padding:20px;">
                        {{ $formations->links() }}
                    </div>
                </div>
                <!-- /.card -->


            </div>
        </div>

    </div><!-- /.container-fluid -->
</section>
<!-- /.content -->

@endsection

@can('delete_formations')

@section('modals')

<div class="modal fade" id="deleteConfirmation" aria-hidden="true" style="display: none;">
  <div class="modal-dialog">
    <div class="modal-content">
      {!! Form::open(['method' => 'delete']) !!}
      <div class="modal-body">
        <p>Est ce que vous voulez supprimer?</p>
        <div class="d-flex justify-content-between">
          <button type="button" class="btn btn-default" data-dismiss="modal">Fermer</button>
          <button type="submit" class="btn btn-danger">Supprimer</button>
        </div>
      </div>
      {!! Form::close() !!}
    </div>
    <!-- /.modal-content -->
  </div>
  <!-- /.modal-dialog -->
</div>

@endsection

@section('scripts')
    <script>
        $('#deleteConfirmation').on('show.bs.modal', function (e) {
        id = $(e.relatedTarget).data('id');
        let url = '{{ route("formations.destroy","id") }}'
        url = url.replace('id', id);
        $('#deleteConfirmation form').attr('action', url);
        });
    </script>
@endsection

@endcan
