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

                    <form method="POST" action="{{route('formations.store') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="card-body">
                            <p>les champs marqués d'un (*) sont obligatoires</p>
                            {{-- Titre --}}
                            <div class="form-group">
                                <label>Titre *</label>
                                <input type="text" class="form-control  @error('titre') is-invalid @enderror"
                                    name="title" placeholder="Titre" required>
                                @error('titre')
                                <span class="error invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- Description --}}
                            <div class="form-group">
                                <label>Description *</label>
                                <textarea name="description" class="textarea @error('description') is-invalid @enderror"
                                    placeholder="Enter text ..."></textarea>
                                @error('description')
                                <span class="error invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- type --}}
                            <div class="form-group">
                                <label>Type *</label>
                                <select class="form-control" id="type" name="type" required>
                                    <option hidden value="">Type de formation</option>
                                    <option value="tic">TIC</option>
                                    <option value="gestion_entreprise">gestion entreprise</option>
                                    <option value="soft_skills">soft skills</option>
                                </select>
                            </div>

                            {{-- modules --}}
                            <div class="form-group">
                                <label>Module </label>
                                <div class="form-group">
                                    <input type="text" multiple="multiple" name="temps[]"
                                        class="form-control  @error('temps') is-invalid @enderror"
                                        placeholder="Durée du module">
                                    @error('temps')
                                    <span class="error invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <input type="text" multiple="multiple" name="titres[]"
                                        class="form-control  @error('titres') is-invalid @enderror"
                                        placeholder="Titre du module">
                                    @error('titres')
                                    <span class="error invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label>Objectifs du module</label>
                                    <textarea name="objectifs[]" multiple="multiple"
                                        class="textarea @error('objectifs') is-invalid @enderror"
                                        placeholder="objectifs de module ..."></textarea>
                                    @error('objectifs')
                                    <span class="error invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                            </div>

                            <button id="ajouterModule" type="button" onclick="moduleAdd()" class="btn btn-primary">Autres
                                modules</button>

                        </div>
                        <!-- /.card-body -->

                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary">Valider</button>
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
    var s="<div class='form-group'><label>Modules :</label><div class='form-group'><input type='text' multiple='multiple' name='temps[]' class='form-control  @error('temps') is-invalid @enderror' placeholder='Durée du module'>@error('temps') <span class='error invalid-feedback'>{{ $message }}</span>@enderror</div><div class='form-group'><input type='text' multiple='multiple' name='titres[]' class='form-control  @error('titres') is-invalid @enderror' placeholder='Titre du module'> @error('titres') <span class='error invalid-feedback'>{{ $message }}</span> @enderror </div> <div class='form-group'>  <label>Objectifs du module</label> <textarea name='objectifs[]' multiple='multiple' class='textarea @error('objectifs') is-invalid @enderror' placeholder='objectifs de module ...'></textarea> @error('objectifs') <span class='error invalid-feedback'>{{ $message }}</span> @enderror </div> </div>"
    function moduleAdd() {
        $( "#ajouterModule" ).before( s);
        $('.textarea').summernote();
    }

</script>
@endsection
