<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Formulaire;
use App\Models\Planning;
use App\Models\Question;

class FormulaireController extends Controller
{
    public function create($planning_id)
    {
        $planning = Planning::findOrFail($planning_id);   // Utilisation de findOrFail pour récupérer le planning ou échouer si non trouvé
        $questions = Question::with('choix')->get();
        return view('formulaires.create', compact('planning', 'questions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom_participant' => 'required|string',
            'planning_id' => 'required|exists:planning,id',
            'reponses' => 'required|array',
        ]);
    
        $nom = $request->nom_participant;
        $planningId = $request->planning_id;
        $reponses = $request->reponses;
        $commentaires = $request->commentaires ?? [];
    
        $sections = [];
        foreach ($reponses as $questionId => $data) {
            $question = Question::find($questionId);
            if ($question) {
                $sections[$question->section] = true;
            }
        }
    
        foreach ($sections as $section => $_) {
            if (!isset($commentaires[$section]) || trim($commentaires[$section]) === '') {
                return redirect()->back()->withErrors([
                    'commentaires['.$section.']' => 'Veuillez écrire un commentaire dans la section "' . ucfirst($section) . '".'
                ])->withInput();
            }
        }
    
        $commentairesParSection = [];
    
        foreach ($reponses as $questionId => $data) {
            $question = Question::find($questionId);
            if (!$question) continue;
    
            $section = $question->section;
    
            if (!isset($commentairesParSection[$section])) {
                $commentairesParSection[$section] = $commentaires[$section] ?? '';
            }
    
            $choixId = null;
    
            if (isset($data['choix_id'])) {
// Répondre à partir des choix habituelles
                $choixId = $data['choix_id'];
            } elseif (isset($data['text']) && trim($data['text']) !== '') {
// La réponse est du texte, nous créons une nouvelle choix
                $nouveauChoix = \App\Models\Choix::create([
                    'question_id' => $questionId,
                    'text_choix' => $data['text'],
                ]);
                $choixId = $nouveauChoix->id;
            }
    
            if ($choixId) {
                Formulaire::create([
                    'nom_participant' => $nom,
                    'planning_id' => $planningId,
                    'question_id' => $questionId,
                    'choix_id' => $choixId,
                    'commentaire' => $commentairesParSection[$section],
                ]);
            }
    
            $commentairesParSection[$section] = '';
        }
    
        return redirect()->back()->with('success', 'Votre évaluation a été enregistrée avec succès.');
    }
    
    
}
