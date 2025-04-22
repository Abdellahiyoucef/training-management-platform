<?php
namespace App\Http\Controllers;

use App\Models\Formation;
use Illuminate\Http\Request;

class FormationController extends Controller
{

    // public function __construct()
    // {
    //  $this->middleware(['permission:list-formation|ajouter-formation|
    //  modifier-formation|supprimer-formation'],["only"=>["index"]]);
    //  $this->middleware(['permission:ajouter-formation'],["only"=>["create","store"]]);
    //  $this->middleware(['permission:modifier-formation'],["only"=>["edit","update"]]);
    //  $this->middleware(['permission:supprimer-formation'],["only"=>["destroy"]]);

    // }    

    public function index()
    {
        $formations = Formation::paginate(5);
        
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
    


      /**
     * Display the specified resource.
     */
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
// Assurez-vous que l'utilisateur est connecté
    $user = auth()->user();

// Vérifier les doublons 
    $alreadyExists = Inscription::where('user_id', $user->id)
                                ->where('formation_id', $formation->id)
                                ->exists();

    if ($alreadyExists) {
        return redirect()->route('formations.index')->with('error', 'Vous êtes déjà inscrit à cette formation.');
    }

// Créer l'enregistrement
    Inscription::create([
        'user_id' => $user->id,
        'formation_id' => $formation->id,
    ]);

    return redirect()->route('formations.index')->with('success', 'Inscription confirmée avec succès !');
}
}
