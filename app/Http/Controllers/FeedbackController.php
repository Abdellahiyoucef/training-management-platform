<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Planning;
use App\Models\Formulaire;
use App\Models\Question;
use App\Notifications\FeedbackSubmitted;
use App\Models\User;

class FeedbackController extends Controller
{

    public function index()
    {
        $formations = Planning::all();
        return view('feedbacks.index', compact('formations'));
        $admins = User::whereHas('roles', fn($q) => $q->where('name', 'admin'))->get();

foreach ($admins as $admin) {
    $admin->notify(new FeedbackSubmitted($feedback));
}
    }
    public function show($planningId, $section)
    {
        // Récupérer la mise en page et son cycle associé
        $planning = Planning::with('formation')->findOrFail($planningId);

        // Sections disponibles (utilisées dans les boutons de navigation)
        $sections = [
            'logistique' => 'Logistique',
            'contenu' => 'Contenu',
            'animateur' => 'Animateur',
        ];

        // Préparation des statistiques pour la section actuelle
        $questions = Question::where('section', $section)->get();
        $stats = [];
        $index = 1;

        foreach ($questions as $question) {
            $responses = Formulaire::where('planning_id', $planningId)
                                   ->where('question_id', $question->id)
                                   ->with('choix')
                                   ->get()
                                   ->groupBy(fn($formulaire) => $formulaire->choix?->text_choix ?? 'Non défini')
                                   ->map->count();

                                   $stats[$question->question] = $responses;
        }

        // Préparation des statistiques globales pour chaque section
        $globalStatsPerSection = [];

        foreach ($sections as $secKey => $secLabel) {
            $sectionStats = [];

            $secQuestions = Question::where('section', $secKey)->get();

            foreach ($secQuestions as $question) {
                $responses = Formulaire::where('planning_id', $planningId)
                    ->where('question_id', $question->id)
                    ->with('choix')
                    ->get()
                    ->groupBy(fn($formulaire) => $formulaire->choix?->text_choix ?? 'Non défini')
                    ->map->count();

                foreach ($responses as $response => $count) {
                    if (!isset($sectionStats[$response])) {
                        $sectionStats[$response] = 0;
                    }
                    $sectionStats[$response] += $count;
                }
            }

            $globalStatsPerSection[$secKey] = $sectionStats;
        }
        return view('feedbacks.show', compact('planning', 'sections', 'section', 'stats', 'globalStatsPerSection'));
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
