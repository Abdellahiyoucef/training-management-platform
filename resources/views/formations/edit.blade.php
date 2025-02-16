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
                    </div>
                    <!-- /.card-header -->

                    <form method="POST" action="{{route('formations.update',$formation->id) }}"
                        enctype="multipart/form-data">
                        <input name="_method" type="hidden" value="PUT">
                        @csrf
                        <div class="card-body">

                            {{-- Titre --}}
                            <div class="form-group">
                                <label>Titre</label>
                                <input type="text" class="form-control  @error('titre') is-invalid @enderror"
                                    name="title" placeholder="Titre" value="{{ old('title',$formation->title) }}">
                                @error('title')
                                <span class="error invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- Description --}}
                            <div class="form-group">
                                <label>Description</label>
                                <textarea name="description" class="textarea @error('description') is-invalid @enderror"
                                    placeholder="Enter text ...">{{ old('description',$formation->description)}}</textarea>
                                @error('description')
                                <span class="error invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- type --}}
                            <div class="form-group">
                                <label>Type :</label>
                                <select class="form-control" id="type" name="type">
                                    @switch($formation->type)
                                    @case('tic')
                                    <option value="tic" selected>tic</option>
                                    <option value="gestion_entreprise">gestion_entreprise</option>
                                    <option value="soft_skills">soft_skills</option>
                                    @break

                                    @case('gestion_entreprise')
                                    <option value="tic">tic</option>
                                    <option value="gestion_entreprise" selected>gestion_entreprise</option>
                                    <option value="soft_skills">soft_skills</option>
                                    @break

                                    @case('soft_skills')
                                    <option value="tic" che>tic</option>
                                    <option value="gestion_entreprise">gestion_entreprise</option>
                                    <option value="soft_skills" selected>soft_skills</option>
                                    @break

                                    @endswitch

                                </select>
                            </div>

                            {{-- modules --}}

                            <div class="form-group">
                                <label>Modules :</label>
                            </div>
                            @foreach ( json_decode($formation->modules) as $module )
                            <div class="form-group">
                                <input type="text" multiple="multiple" name="temps[]"
                                    class="form-control  @error('temps') is-invalid @enderror"
                                    placeholder="Temp de module" value="{{ $module->time }}">
                                @error('temps')
                                <span class="error invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <input type="text" multiple="multiple" name="titres[]"
                                    class="form-control  @error('titres') is-invalid @enderror"
                                    placeholder="titre de module" value="{{ $module->titre }}">
                                @error('titres')
                                <span class="error invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <textarea name="objectifs[]" multiple="multiple"
                                    class="textarea @error('description') is-invalid @enderror"
                                    placeholder="objectifs de module ..."> {{ $module->objectif }}</textarea>
                                @error('objectifs')
                                <span class="error invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                            @endforeach


                            <button id="ajouterModule" type="button" onclick="moduleAdd()"
                                class="btn btn-primary">autres
                                modules</button>

                        </div>
                        <!-- /.card-body -->

                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary">Valider</button>
                            <a type="button" href="{{route('formations.index')}}" class="btn btn-primary">Annuler</a>
                        </div>

                    </form>

                </div>
                <!-- /.card -->
            </div>
        </div>
    </div><!-- /.container-fluid -->
</section>
<!-- /.content -->

<script>
    var s="<div class='form-group'><label>Modules :</label><div class='form-group'><input type='text' multiple='multiple' name='temps[]' class='form-control  @error('temps') is-invalid @enderror' placeholder='Temp de module'>@error('temps') <span class='error invalid-feedback'>{{ $message }}</span>@enderror</div><div class='form-group'><input type='text' multiple='multiple' name='titres[]' class='form-control  @error('titres') is-invalid @enderror' placeholder='titre de module'> @error('titres') <span class='error invalid-feedback'>{{ $message }}</span> @enderror </div> <div class='form-group'> <textarea name='objectifs[]' multiple='multiple' class='textarea @error('objectifs') is-invalid @enderror' placeholder='objectifs de module ...'></textarea> @error('objectifs') <span class='error invalid-feedback'>{{ $message }}</span> @enderror </div> </div>"
    function moduleAdd() {
        $( "#ajouterModule" ).before( s);
        $('.textarea').summernote()
    }

</script>
@endsection
