<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Formation;
use App\Models\Inscription;

class InscriptionController extends Controller
{
    public function inscrire(Formation $formation)
    {

        return view('formations.confirmation', compact('formation'));
    }

    public function store(Request $request, Formation $formation)
    {
        $user = auth()->user();

        $alreadyExists = Inscription::where('user_id', $user->id)
                                    ->where('formation_id', $formation->id)
                                    ->exists();

        if ($alreadyExists) {
            return redirect()->route('formations.index')->with('error', 'Vous êtes déjà inscrit à cette formation.');
        }

        Inscription::create([
            'user_id' => $user->id,
            'formation_id' => $formation->id,
        ]);

        return redirect()->route('formations.index')->with('success', 'Inscription confirmée avec succès !');
    }


public function listFormationsWithInscrits()
{
    $formations = Formation::has('inscriptions')->withCount('inscriptions')->get();

    return view('inscriptions.liste_inscrits', compact('formations'));
}


public function showInscrits(Formation $formation)
{
    $inscrits = $formation->inscriptions()->with('user')->get();

    return view('inscriptions.inscrits_par_formation', compact('formation', 'inscrits'));
}
}


