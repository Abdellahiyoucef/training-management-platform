<?php

namespace App\Http\Controllers;

use App\Models\Formation;
use App\Models\Catalogue;
use Illuminate\Http\Request;
use App\Models\Inscription;


class FormationController extends Controller
{
    public function index()
    {
        // $formations = Formation::paginate(5);
            $formations = Formation::with('inscriptions')->paginate(5);

      return view('formations.index', compact('formations'));
    }
  
    public function create()
    {
        return view('formations.create');  
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom_formation' => 'required|string|max:255',
            'periode_formation' => 'required|string|max:255',
        ]);

        Formation::create($request->all());
        return redirect()->route('formations.index')->with('success', 'La formation a bien été ajoutée.');
    }
    
    public function show(string $id)
{
    $formation = Formation::findOrFail($id);
    return view('formations.show', compact('formation'));
}

    public function edit(Formation $formation)
    {
        return view('formations.edit', compact('formation'));
    }

    public function update(Request $request, Formation $formation)
    {
        $request->validate([
            'nom_formation' => 'required|string|max:255',
            'periode_formation' => 'required|string|max:255',
        ]);

        $formation->update($request->all());
        return redirect()->route('formations.index')->with('success', 'Formation mis à jour avec succès.');
    }

    public function destroy(Formation $formation)
    {
        $formation->delete();
        return redirect()->route('formations.index')->with('success', 'Formation supprimé avec succès.');
    }

    public function inscrire(Formation $formation)
{
    return view('formations.confirmation', compact('formation'));
}
public function storeInscription(Request $request, Formation $formation)
{
    $user = auth()->user();
    $max = 10;

    $nombreInscrits = Inscription::where('formation_id', $formation->id)->count();

    if ($nombreInscrits < $max) {
        Inscription::create([
            'user_id' => $user->id,
            'formation_id' => $formation->id,
        ]);

        return redirect()->route('formations.index')
                         ->with('success', 'Votre inscription a été enregistrée avec succès.');
    } else {
        return redirect()->back()
                         ->with('error', 'Le nombre maximum de participants est atteint.');
    }
}

public function annulerInscription(Formation $formation)
{
    $user = auth()->user();

    $inscription = Inscription::where('user_id', $user->id)
                                ->where('formation_id', $formation->id)
                                ->first();

   
        $inscription->delete();
        return redirect()->route('formations.index')->with('success', 'Votre inscription a été annulée.');
    

}
}
