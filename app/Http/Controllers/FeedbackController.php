<?php

namespace App\Http\Controllers;
use App\Models\Formulaire;
use Illuminate\Http\Request;
use App\Models\Reponse;

class FeedbackController extends Controller
{
    public function index()
    {
// Récupérer tous les formulaires avec les réponses associées
$feedbacks = Formulaire::with(['reponses'])->get();

return view('feedbacks.index', compact('feedbacks'));
    }
}
