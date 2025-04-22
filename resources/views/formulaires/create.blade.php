
@extends('adminlte::page')

@section('content')
<div class="container">


    <h2 class="mb-4 text-center">Évaluation de la formation</h2>
    <form method="POST" action="{{ route('formulaires.store') }}">
        @csrf
        <div class="mb-3">
            <label for="nom_participant" class="form-label">Nom du participant</label>
            <input type="text" class="form-control" name="nom_participant" required>
            <div class="mb-3">
    <label class="form-label">Nom de Formation</label>
    <input type="text" class="form-control" value="{{ $planning->formation->nom_formation }}" readonly>
    <input type="hidden" name="planning_id" value="{{ $planning->id }}">
</div>
<!--  Première Section : Logistique -->
    
<h2>Logistique</h2>
<div class="card">
    <div class="card-header">
        <table class="table ">
            <tbody>
                <!-- Question 1 -->
                <tr>
                    <td>
                        <strong>Les locaux et l'organisation matérielle ont fourni un environnement de qualité propice à soutenir l'effort de formation</strong>
                        <div class="d-flex justify-content-between mt-2">
                            <div class="form-check">
                                <input type="radio"id="logistique_1_1"  name="logistique_1" value="1" required>
                                <label class="form-check-label"for="logistique_1_1">Fortement d'accord</label>
                            </div>
                            <div class="form-check">
                                <input type="radio"id="logistique_1_2"  name="logistique_1" value="2" required>
                                <label class="form-check-label"for="logistique_1_2">D'accord</label>
                            </div>
                            <div class="form-check">
                                <input type="radio"id="logistique_1_3"  name="logistique_1" value="3" required>
                                <label class="form-check-label"for="logistique_1_3">En désaccord</label>
                            </div>
                            <div class="form-check">
                                <input type="radio"id="logistique_1_4"  name="logistique_1" value="4" required>
                                <label class="form-check-label"for="logistique_1_4">Fortement en désaccord</label>
                            </div>
                        </div>
                    </td>
                </tr>

                <!-- Question 2 -->
                <tr>
                    <td>
                        <strong>Les équipements étaient adéquats</strong>
                        <div class="d-flex justify-content-between mt-2">
                            <div class="form-check">
                                <input type="radio"id="logistique_2_1"  name="logistique_2" value="1" required>
                                <label class="form-check-label"for="logistique_2_1">Fortement d'accord</label>
                            </div>
                            <div class="form-check">
                                <input type="radio"id="logistique_2_2"  name="logistique_2" value="2" required>
                                <label class="form-check-label"for="logistique_2_2">D'accord</label>
                            </div>
                            <div class="form-check">
                                <input type="radio"id="logistique_2_3"  name="logistique_2" value="3" required>
                                <label class="form-check-label"for="logistique_2_3">En désaccord</label>
                            </div>
                            <div class="form-check">
                                <input type="radio"id="logistique_2_4"  name="logistique_2" value="4" required>
                                <label class="form-check-label"for="logistique_2_4">Fortement en désaccord</label>
                            </div>
                        </div>
                    </td>
                </tr>

                <!-- Question 3 -->
                <tr>
                    <td>
                        <strong>La documentation remise lors de la session était</strong>
                        <div class="d-flex justify-content-between mt-2">
                            <div class="form-check">
                                <input type="radio"id="logistique_3_1"  name="logistique_3" value="1" required>
                                <label class="form-check-label"for="logistique_3_1">Excellente</label>
                            </div>
                            <div class="form-check">
                                <input type="radio" id="logistique_3_2" name="logistique_3" value="2" required>
                                <label class="form-check-label"for="logistique_3_2">Bonne</label>
                            </div>
                            <div class="form-check">
                                <input type="radio"id="logistique_3_3"  name="logistique_3" value="3" required>
                                <label class="form-check-label"for="logistique_3_3">Pauvre</label>
                            </div>
                            <div class="form-check">
                                <input type="radio"id="logistique_3_4"  name="logistique_3" value="4" required>
                                <label class="form-check-label"for="logistique_3_4">Insatisfaisante</label>
                            </div>
                        </div>
                    </td>
                </tr>

                <!-- Commentaire -->
                <tr>
                <td>
                <div class="mb-3">
            <label class="form-label">Commentaire :</label>
            <textarea name="logistique_commentaire" class="form-control" placeholder="Ajouter un commentaire..."required></textarea>
        </div>
        
        </td>
        </tr>
            </tbody>
        </table>
    </div>
</div>

<!--  Deuxième section : Contenu -->
     <h2>Contenu</h2>
<div class="card">
    <div class="card-header">
        <table class="table">
            <tbody>
                <!-- Question 1 -->
                <tr>
                    <td>
                        <strong>Le contenu de la formation a répondu à mes besoins de formation</strong>
                        <div class="d-flex justify-content-between mt-2">
                            <div class="form-check">
                                <input type="radio" id="contenu_1_1" name="contenu_1" value="1" required>
                                <label class="form-check-label"for="contenu_1_1">Totalement</label>
                            </div>
                            <div class="form-check">
                                <input type="radio" id="contenu_1_2"name="contenu_1" value="2" required>
                                <label class="form-check-label"for="contenu_1_2">Beaucoup</label>
                            </div>
                            <div class="form-check">
                                <input type="radio"id="contenu_1_3" name="contenu_1" value="3" required>
                                <label class="form-check-label"for="contenu_1_3">Un peu</label>
                            </div>
                            <div class="form-check">
                                <input type="radio"id="contenu_1_4" name="contenu_1" value="4" required>
                                <label class="form-check-label"for="contenu_1_4">Très peu</label>
                            </div>
                        </div>
                    </td>
                </tr>

                <!-- Question 2 -->
                <tr>
                    <td>
                        <strong>La formation améliorera-t-elle mes tâches actuelles ?</strong>
                        <div class="d-flex justify-content-between mt-2">
                            <div class="form-check">
                                <input type="radio"id="contenu_2_1" name="contenu_2" value="1" required>
                                <label class="form-check-label"for="contenu_2_1">Fortement d'accord</label>
                            </div>
                            <div class="form-check">
                                <input type="radio"id="contenu_2_2" name="contenu_2" value="2" required>
                                <label class="form-check-label"for="contenu_2_2">D'accord</label>
                            </div>
                            <div class="form-check">
                                <input type="radio"id="contenu_2_3" name="contenu_2" value="3" required>
                                <label class="form-check-label"for="contenu_2_3">En désaccord</label>
                            </div>
                            <div class="form-check">
                                <input type="radio"id="contenu_2_4" name="contenu_2" value="4" required>
                                <label class="form-check-label"for="contenu_2_4">Fortement en désaccord</label>
                            </div>
                        </div>
                    </td>
                </tr>

                <!-- Question 3 -->
<tr>
    <td>
        <strong>Les méthodes pédagogiques (tels que exposés, simulations, étude de cas, exemples pratiques, ...) 
            utilisés pour favoriser la compréhension et l'apprentissage ont été</strong>
        <div class="d-flex justify-content-between mt-2">
            <div class="form-check">
                <input type="radio" id="contenu_3_1" name="contenu_3" value="1" required>
                <label class="form-check-label" for="contenu_3_1">Très utiles</label>
            </div>
            <div class="form-check">
                <input type="radio" id="contenu_3_2" name="contenu_3" value="2" required>
                <label class="form-check-label" for="contenu_3_2">Utiles</label>
            </div>
            <div class="form-check">
                <input type="radio" id="contenu_3_3" name="contenu_3" value="3" required>
                <label class="form-check-label" for="contenu_3_3">Peu utiles</label>
            </div>
            <div class="form-check">
                <input type="radio" id="contenu_3_4" name="contenu_3" value="4" required>
                <label class="form-check-label" for="contenu_3_4">Inutiles</label>
            </div>
        </div>
    </td>
</tr>

      <!-- Question 4 -->
<tr>
    <td>
        <strong>La durée de la formation a été</strong>
        <div class="d-flex justify-content-between mt-2">
            <div class="form-check">
                <input type="radio" id="contenu_4_1" name="contenu_4" value="1" required>
                <label class="form-check-label" for="contenu_4_1">Trop longue</label>
            </div>
            <div class="form-check">
                <input type="radio" id="contenu_4_2" name="contenu_4" value="2" required>
                <label class="form-check-label" for="contenu_4_2">Suffisante</label>
            </div>
            <div class="form-check">
                <input type="radio" id="contenu_4_3" name="contenu_4" value="3" required>
                <label class="form-check-label" for="contenu_4_3">Courte</label>
            </div>
            <div class="form-check">
                <input type="radio" id="contenu_4_4" name="contenu_4" value="4" required>
                <label class="form-check-label" for="contenu_4_4">Trop courte</label>
            </div>
        </div>
    </td>
</tr>

     <!-- Question 5 -->
     <tr>
    <td>
        <strong>Le temps consacré aux questions des participants a été</strong>
        <div class="d-flex justify-content-between mt-2">
            <div class="form-check">
                <input type="radio" id="contenu_5_1" name="contenu_5" value="1" required>
                <label class="form-check-label" for="contenu_5_1">Trop long</label>
            </div>
            <div class="form-check">
                <input type="radio" id="contenu_5_2" name="contenu_5" value="2" required>
                <label class="form-check-label" for="contenu_5_2">Suffisant</label>
            </div>
            <div class="form-check">
                <input type="radio" id="contenu_5_3" name="contenu_5" value="3" required>
                <label class="form-check-label" for="contenu_5_3">Court</label>
            </div>
            <div class="form-check">
                <input type="radio" id="contenu_5_4" name="contenu_5" value="4" required>
                <label class="form-check-label" for="contenu_5_4">Trop court</label>
            </div>
        </div>
    </td>
</tr>

     <!-- Question 6 -->
     <tr>
     <td>
    <strong>Les contenus des thèmes ont-ils été entièrement développés ?</strong>
    <textarea class="form-control mt-2" name="contenu_6"required></textarea>
    </td>
    </tr>

                <!-- Commentaire -->
                <tr>
                <td>
                <div class="mb-3">
            <label class="form-label">Commentaire :</label>
            <textarea name="contenu_commentaire" class="form-control" placeholder="Ajouter un commentaire..."required></textarea>
            @error('contenu_commentaire')
        <div class="text-danger">{{ $message }}</div>
    @enderror
        </div>
        </td>
        </tr>

            </tbody>
        </table>
    </div>
</div>



<!--  Troisième Section : Animateur(s) -->
    
<h2>Animateur(s)</h2>
<div class="card">
    <div class="card-header">
        <table class="table ">
            <tbody>
                <!-- Question 1 -->
                <tr>
    <td>
        <strong>L'animateur a-t-il bien préparé la formation ?</strong>
        <div class="d-flex justify-content-between mt-2">
            <div class="form-check">
                <input type="radio" id="animateur_1_1" name="animateur_1" value="1" required>
                <label class="form-check-label" for="animateur_1_1">Fortement d'accord</label>
            </div>
            <div class="form-check">
                <input type="radio" id="animateur_1_2" name="animateur_1" value="2" required>
                <label class="form-check-label" for="animateur_1_2">D'accord</label>
            </div>
            <div class="form-check">
                <input type="radio" id="animateur_1_3" name="animateur_1" value="3" required>
                <label class="form-check-label" for="animateur_1_3">En désaccord</label>
            </div>
            <div class="form-check">
                <input type="radio" id="animateur_1_4" name="animateur_1" value="4" required>
                <label class="form-check-label" for="animateur_1_4">Fortement en désaccord</label>
            </div>
        </div>
    </td>
</tr>


                <!-- Question 2 -->
                <tr>
    <td>
        <strong>La maîtrise de connaissances du contenu par l'animateur était-elle ?</strong>
        <div class="d-flex justify-content-between mt-2">
            <div class="form-check">
                <input type="radio" id="animateur_2_1" name="animateur_2" value="1" required>
                <label class="form-check-label" for="animateur_2_1">Excellente</label>
            </div>
            <div class="form-check">
                <input type="radio" id="animateur_2_2" name="animateur_2" value="2" required>
                <label class="form-check-label" for="animateur_2_2">Bonne</label>
            </div>
            <div class="form-check">
                <input type="radio" id="animateur_2_3" name="animateur_2" value="3" required>
                <label class="form-check-label" for="animateur_2_3">Acceptable</label>
            </div>
            <div class="form-check">
                <input type="radio" id="animateur_2_4" name="animateur_2" value="4" required>
                <label class="form-check-label" for="animateur_2_4">Insatisfaisante</label>
            </div>
        </div>
    </td>
</tr>


                <!-- Question 3 -->
                <tr>
    <td>
        <strong>La présentation de l'animateur était-elle ?</strong>
        <div class="d-flex justify-content-between mt-2">
            <div class="form-check">
                <input type="radio" id="animateur_3_1" name="animateur_3" value="1" required>
                <label class="form-check-label" for="animateur_3_1">Excellente</label>
            </div>
            <div class="form-check">
                <input type="radio" id="animateur_3_2" name="animateur_3" value="2" required>
                <label class="form-check-label" for="animateur_3_2">Bonne</label>
            </div>
            <div class="form-check">
                <input type="radio" id="animateur_3_3" name="animateur_3" value="3" required>
                <label class="form-check-label" for="animateur_3_3">Acceptable</label>
            </div>
            <div class="form-check">
                <input type="radio" id="animateur_3_4" name="animateur_3" value="4" required>
                <label class="form-check-label" for="animateur_3_4">Insatisfaisante</label>
            </div>
        </div>
    </td>
</tr>

<tr>
    <td>
        <strong>L'interactivité (débat et dialogue) de la formation était-elle ?</strong>
        <div class="d-flex justify-content-between mt-2">
            <div class="form-check">
                <input type="radio" id="animateur_4_1" name="animateur_4" value="1" required>
                <label class="form-check-label" for="animateur_4_1">Excellente</label>
            </div>
            <div class="form-check">
                <input type="radio" id="animateur_4_2" name="animateur_4" value="2" required>
                <label class="form-check-label" for="animateur_4_2">Bonne</label>
            </div>
            <div class="form-check">
                <input type="radio" id="animateur_4_3" name="animateur_4" value="3" required>
                <label class="form-check-label" for="animateur_4_3">Acceptable</label>
            </div>
            <div class="form-check">
                <input type="radio" id="animateur_4_4" name="animateur_4" value="4" required>
                <label class="form-check-label" for="animateur_4_4">Insatisfaisante</label>
            </div>
        </div>
    </td>
</tr>


              
             <!-- Commentaire -->
             <tr>
                <td>
                <div class="mb-3">
            <label class="form-label">Commentaire :</label>
            <textarea name="animateur_commentaire" class="form-control" placeholder="Ajouter un commentaire..."required></textarea>
            @error('animateur_commentaire')
        <div class="text-danger">{{ $message }}</div>
    @enderror
        </div>
        </td>
        </tr>

            </tbody>
        </table>
    </div>
</div>

<button type="submit" class="btn btn-dark w-100 mt-4">Envoyer</button>
        

    </form>

   
</div></br></br>
@if(session('success'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            Swal.fire({
                icon: 'success',
                title: 'Succès',
                text: '{{ session('success') }}',
                confirmButtonText: 'OK',
                confirmButtonColor: '#3085d6'
            });
        });
    </script>
@endif
@endsection