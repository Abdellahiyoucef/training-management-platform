<?php

namespace App\Http\Controllers;

use App\Models\Formulaire;
use App\Models\Planning;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    public function index()
    {
        $formations = Planning::all();
        return view('feedbacks.index', compact('formations'));
    }

    public function show($planning_id, $section = 'logistique')
    {
        $planning = Planning::findOrFail($planning_id);

        $sections = [
            'logistique' => 3,
            'contenu' => 6,
            'animateur' => 4
        ];

        if (!array_key_exists($section, $sections)) {
            abort(404);
        }


// Récupère les statistiques pour la section spécifiée uniquement
        $stats = $this->getStats($section, $sections[$section], $planning_id);

        return view('feedbacks.show', compact('planning', 'stats', 'section', 'sections'));
    }

    private function getStats($section, $count, $planning_id)
    {
        $stats = [];

        for ($i = 1; $i <= $count; $i++) {
            $responses = Formulaire::where('planning_id', $planning_id)
                ->select("{$section}_{$i} as reponse")
                ->get()
                ->groupBy('reponse')
                ->map->count();

            $stats[$i] = $responses;
        }

        return $stats;
    }

    public function showComments($planningId, $section)
{
    $commentFields = [
        'logistique' => 'logistique_commentaire',
        'contenu' => 'contenu_commentaire',
        'animateur' => 'animateur_commentaire',
    ];

    if (!isset($commentFields[$section])) {
        abort(404, "Section not found");
    }

// Récupère les commentaires uniquement pour la section demandée
    $comments = Formulaire::where('planning_id', $planningId)
        ->whereNotNull($commentFields[$section]) 
        ->select('nom_participant', $commentFields[$section] . ' as contenu_commentaire')
        ->get();

    return view('feedbacks.comments', compact('comments', 'section', 'planningId'));
}
}
