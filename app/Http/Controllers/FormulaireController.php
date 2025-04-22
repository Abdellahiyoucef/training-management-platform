<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Formulaire;
use App\Models\Reponse;
use App\Models\Planning;

class FormulaireController extends Controller
{
    /**
     * Afficher la page de création du formulaire.
     */
    public function create(Request $request)
    {
        $planning = Planning::where('id', $request->input('planning_id'))->firstOrFail();
        return view('formulaires.create', compact('planning'));
    }


    /**
     * Stocker un nouveau formulaire avec les réponses associées.
     */
    public function store(Request $request)
    {

        $request->validate([

            'planning_id' => 'required|exists:planning,id',
            'nom_participant' => 'required|string|max:255',

            'logistique_1' => 'required|string',
            'logistique_2' => 'required|string',
            'logistique_3' => 'required|string',
            'logistique_commentaire' => 'nullable|string',

            'contenu_1' => 'required|string',
            'contenu_2' => 'required|string',
            'contenu_3' => 'required|string',
            'contenu_4' => 'required|string',
            'contenu_5' => 'required|string',
            'contenu_6' => 'required|string',
            'contenu_commentaire' => 'nullable|string',

            'animateur_1' => 'required|string',
            'animateur_2' => 'required|string',
            'animateur_3' => 'required|string',
            'animateur_4' => 'required|string',
            'animateur_commentaire' => 'required|string|max:1000',
        ], [
            'logistique_commentaire.required' => 'Veuillez ajouter un commentaire.',
            'contenu_commentaire.required' => 'Veuillez ajouter un commentaire.',
            'animateur_commentaire.required' => 'Veuillez ajouter un commentaire.',
        ]);
        // Enregistrement des réponses associées
        Formulaire::create($request->all());

        return redirect()->back()->with('success', 'Votre évaluation a été enregistrée avec succès.');
    }

}

