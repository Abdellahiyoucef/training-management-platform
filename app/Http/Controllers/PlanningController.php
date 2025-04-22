<?php
namespace App\Http\Controllers;

use App\Models\Planning;
use App\Models\Formation;
use Illuminate\Http\Request;

class PlanningController extends Controller
{
    public function index()
    {
        $plannings = Planning::with('formation')->paginate(2);
        return view('plannings.index', compact('plannings'));
    }

    public function create()
    {
        $formations = Formation::all(); // Récupérer toutes les formations pour la liste déroulante
        return view('plannings.create', compact('formations'));
    }

    public function store(Request $request)
    {
        // Validation des champs
        $validated = $request->validate([
            'nom_formateur' => 'required|string|max:255',
            'date_début' => 'required|date',  
            'date_fin' => 'required|date|after_or_equal:date_début',
            'lieu_formation' => 'required|string|max:255',
            'formation_id' => 'required|exists:formation,id',  
        ]);
    
        // Création du planning
        Planning::create($validated);
    
        return redirect()->route('plannings.index')->with('success', 'Planning créé avec succès.');
    }

      /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $planning = Planning::with('formation')->findOrFail($id);
        return view('plannings.show', compact('planning'));
    }
    public function edit(Planning $planning)
    {
        $formations = Formation::all(); // Récupérer toutes les formations pour la liste déroulante
        return view('plannings.edit', compact('planning', 'formations'));
    }


    

    public function update(Request $request, Planning $planning)
    {
        // Validation des champs
        $request->validate([
            'nom_formateur' => 'required|string|max:255',
            'date_début' => 'required|date', 
            'date_fin' => 'required|date|after_or_equal:date_début',
            'lieu_formation' => 'required|string|max:255',
            'formation_id' => 'required|exists:formation,id',
        ]);

        $planning->update($request->all());

        return redirect()->route('plannings.index')->with('success', 'Planning mis à jour avec succès.');
    }

    public function destroy(Planning $planning)
    {
        $planning->delete();
        return redirect()->route('plannings.index')->with('success', 'Planning supprimé avec succès.');
    }
}
