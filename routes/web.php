<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use spatie\Permission\Models\HasRoles;
use spatie\Permission\Models\Role;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\FormationController;
use App\Http\Controllers\CatalogueController;
use App\Http\Controllers\PlanningController;
use App\Http\Controllers\FormulaireController;
use App\Http\Controllers\FeedbackController;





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

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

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
Route::get('/formulaires', [FormulaireController::class, 'create'])->name('formulaires.create');
Route::post('/formulaires', [FormulaireController::class, 'store'])->name('formulaires.store');




Route::middleware(['auth'])->group(function () {
    Route::get('/feedbacks', [FeedbackController::class, 'index'])->name('feedbacks.index');
    // Route::get('/feedbacks/{formation}', [FeedbackController::class, 'show'])->name('feedbacks.show');
});