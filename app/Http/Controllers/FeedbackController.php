<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Planning;
use App\Models\Formulaire;
use App\Models\Question;

class FeedbackController extends Controller
{
    public function index()
    {
        $formations = Planning::all();
        return view('feedbacks.index', compact('formations'));
    }

    public function show($planningId, $section)
    {
        // Récupérer la mise en page et son cycle associé
        $planning = Planning::with('formation')->findOrFail($planningId);

        // Récupérer toutes les questions appartenant à cette section
        $questions = Question::where('section', $section)->get();

        // Préparation des statistiques
        $stats = [];
        $index = 1;

        foreach ($questions as $question) {
            $responses = Formulaire::where('planning_id', $planningId)
                                   ->where('question_id', $question->id)
                                   ->with('choix') // لجلب النص المرتبط بالـ choix_id
                                   ->get()
                                   ->groupBy(fn($formulaire) => $formulaire->choix?->text_choix ?? 'Non défini')
                                   ->map->count();
        
            $stats["Question $index"] = $responses;
            $index++;
        }

        // Sections disponibles (utilisées dans les boutons de navigation)
        $sections = [
            'logistique' => 'Logistique',
            'contenu' => 'Contenu',
            'animateur' => 'Animateur',
        ];

        return view('feedbacks.show', compact('planning', 'section', 'sections', 'stats', 'questions'));
    }

    public function showComments($planningId, $section)
    {
        $commentaires = Formulaire::where('planning_id', $planningId)
    ->whereNotNull('commentaire')
    ->select('nom_participant', 'commentaire')
    ->whereHas('question', function ($query) use ($section) {
        $query->where('section', $section);
    })
    ->get();

        return view('feedbacks.comments', compact('commentaires', 'section', 'planningId'));
    }
}
