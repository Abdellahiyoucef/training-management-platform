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
        $formations = Formation::paginate(1);
        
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
        return redirect()->route('formations.index')->with('success');
    }
    

//     public function showForm($id)
// {
//     $formation = Formation::find($id); // Récupère la formation par son ID
//     return view('formulaire', compact('formation')); // Passe la formation à la vue
// }
      /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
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
        return redirect()->route('formations.index')->with('success', 'Formation updated successfully.');
    }

    public function destroy(Formation $formation)
    {
        $formation->delete();
        return redirect()->route('formations.index')->with('success', 'Formation deleted successfully.');
    }

}
