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
                        <h3 class="card-title">Planning des formations</h3>
                    </div>
                    <!-- /.card-header -->

                    <form method="POST" action="{{ route('formations-planning.update',$formations_planning->id) }}"
                        enctype="multipart/form-data">
                        <input name="_method" type="hidden" value="PUT">
                        @csrf
                        <div class="card-body">



                            <div class="form-group">
                                <label>Titre</label>
                                <select name="formation_id" class="form-control">
                                    @foreach($formations as $item)
                                        <option value="{{ $item->id }}" {{ $formations_planning->formation_id == $item->id ? 'selected' :''}}>{{ $item->title }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Date de début</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">
                                            <i class="far fa-calendar-alt"></i>
                                        </span>
                                    </div>
                                    <input name="start_date" type="date" class="form-control float-right date-picker @error('start_date') is-invalid @enderror" value="{{ old('start_date',\Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $formations_planning->start_date)->format('Y-m-d'))}}">
                                    @error('start_date')
                                    <span class="error invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Date de fin</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">
                                            <i class="far fa-calendar-alt"></i>
                                        </span>
                                    </div>
                                    <input name="end_date" type="date" class="form-control float-right date-picker @error('end_date') is-invalid @enderror" value="{{ old('end_date',\Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $formations_planning->end_date)->format('Y-m-d'))}}">
                                    @error('end_date')
                                    <span class="error invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                           
                            <div class="form-group">
                                <label>Site</label>



                                <select name="site_id" class="form-control">
                                    @foreach($sites->take(3) as $item)
                                        <option value="{{ $item->id }}" {{ $formations_planning->site_id == $item->id ? 'selected' :''}}>{{ $item->site_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Image</label>
                                <div class="custom-file">
                                    <input type="file" name="image" class="custom-file-input" id="customFile">
                                    <label class="custom-file-label" for="customFile">Ajouter une image</label>
                                </div>
                            </div>

                        
                        </div>
                        <!-- /.card-body -->

                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary">Valider</button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div><!-- /.container-fluid -->



</section>
@endsection
