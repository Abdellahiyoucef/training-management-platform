@extends('admin.layouts.default')

@section('content')

<!-- Main content -->
  <section class="content-wrapper">
      <div class="container-fluid">
        
        @if (session('success'))
        <div class="alert alert-success alert-dismissible mt-3 mb-3">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
            <h4><i class="icon fa fa-check"></i> Succès!</h4>
            {{ session('success') }}
        </div>
        @endif

        <div class="row">
          <div class="col-lg-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Planning des formations</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table class="table table-bordered">
                  <thead>                  
                    <tr>
                      <th>Titre</th>
                      <th>Date de début</th>
                      <th>Date de fin</th>
                      <th>Site</th>
                      <th>Image</th>
                      <th>Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach ($formations_planning as $item)
                    <tr>
                    <td>{{ $item->formation ? $item->formation->title : ''}}</td>
                      <td>{{ Carbon\Carbon::parse($item->start_date)->format('d-m-Y') }}</td>
                      <td>{{ Carbon\Carbon::parse($item->end_date)->format('d-m-Y') }}</td>
                      <td>{{ $item->site ? $item->site->site_name : ''}}</td>
                      <td><img src="{{ asset($item->image) }}" class="img-fluid small-img" alt=""></td>
                      <td>
                      <div class="btn-group">
                        @can('edit_planning_des_formations')
                        <a type="button" href="{{route('formations-planning.edit', $item->id)}}" class="btn btn-warning"><i class="fas fa-pencil-alt"> </i> </a>
                        @endcan
                        @can('delete_planning_des_formations')
                        <a type="button" href="#" data-toggle="modal" data-target="#deleteConfirmation" data-id="{{ $item->id }}" class="btn btn-danger"><i class="fas fa-trash"> </i> </a>
                        @endcan

                      
                      </div>
                    </td>

                    </tr>
                   @endforeach
                  </tbody>
                </table>
              </div>
              <!-- /.card-body -->
              <div class="text-center">
               {{$formations_planning->links() }}
              </div>
            </div>
            <!-- /.card -->

        
          </div>
        </div>
      
      </div><!-- /.container-fluid -->
 </section>
    <!-- /.content -->

@endsection

@can('delete_planning_des_formations')

@section('modals')

<div class="modal fade" id="deleteConfirmation" aria-hidden="true" style="display: none;">
  <div class="modal-dialog">
    <div class="modal-content">
      {!! Form::open(['method' => 'delete']) !!}
      <div class="modal-body">
        <p>Est ce vous voulez supprimer?</p>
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
    let url = '{{ route("formations-planning.destroy","id") }}'
    url = url.replace('id', id);
    $('#deleteConfirmation form').attr('action', url);
  });
</script>
    
@endsection

@endcan