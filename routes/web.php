<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use spatie\Permission\Models\HasRoles;
use spatie\Permission\Models\Role;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\FormationController;
use App\Http\Controllers\CatalogueController;
use App\Http\Controllers\PlanningController;
use App\Http\Controllers\FormulaireController;
use App\Http\Controllers\FeedbackController;


use App\Http\Controllers\InscriptionController;



Route::get('/notifications/mark-all-read', function () {
    auth()->user()->unreadNotifications->markAsRead();
    return redirect()->back();
})->name('notifications.markAllRead');


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/formations/create', [FormationController::class, 'create'])->name('formations.create');
Route::post('/formations', [FormationController::class, 'store'])->name('formations.store');
Route::get('/formulaire/{id}', [FormationController::class, 'showForm'])->name('formulaire.show');
Route::get('/', function () {
    return view('welcome');
});


Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::group(['middleware' => ['auth']], function () {
    Route::resource('users', UserController::class);
    Route::resource('roles', RoleController::class);
});

Route::get('formations/{formation}/feedbacks', [FormationController::class, 'feedbacks'])->name('formations.feedbacks');

Route::resource('formations', FormationController::class);
Route::resource('catalogue', CatalogueController::class);
Route::resource('plannings', PlanningController::class);
Route::get('/formulaires/{planning_id}', [FormulaireController::class, 'create'])->name('formulaires.create');
Route::post('/formulaire.store', [FormulaireController::class, 'store'])->name('formulaire.store');


Route::get('/feedbacks', [FeedbackController::class, 'index'])->name('feedbacks.index');
Route::get('feedbacks/{planning}/{section}', [FeedbackController::class, 'show'])->name('feedbacks.show');
Route::get('/feedbacks/{planning}/comments/{section}', [FeedbackController::class, 'showComments'])
    ->name('feedbacks.comments');
Route::get('/formulaires/{planning_id}/results', [FormulaireController::class, 'showResults'])->name('formulaires.results');



Route::get('/formations/{formation}/inscrire', [InscriptionController::class, 'inscrire'])->name('inscriptions.inscrire');
Route::post('/formations/{formation}/inscrire', [InscriptionController::class, 'store'])->name('inscriptions.store');
Route::delete('/inscriptions/{formation}', [FormationController::class, 'annulerInscription'])->name('inscriptions.destroy');

Route::get('/inscriptions', [InscriptionController::class, 'listFormationsWithInscrits'])->name('formations.inscrits');
Route::get('/formations/{formation}/inscrits', [InscriptionController::class, 'showInscrits'])->name('formations.showInscrits');
