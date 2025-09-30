<?php
namespace App\Http\Controllers;

use App\Models\Catalogue;
use App\Models\Formation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class CatalogueController extends Controller
{

    public function index()
    {
        $catalogues = Catalogue::select('formations_id', DB::raw('MIN(id) as id'), DB::raw('MAX(description) as description'))
        ->groupBy('formations_id')  
        ->paginate(5);
        foreach ($catalogues as $catalogue) {
    $catalogue->custom_id = Catalogue::find($catalogue->id)->custom_id;
}
        return view('catalogue.index', compact('catalogues'));
    }
    public function create()
{
    $formations = Formation::all(); 
    return view('catalogue.create', compact('formations'));
}

     // Stocke les données dans la base
     public function store(Request $request)
     {
         $request->validate([
             'formations_id' => 'required|exists:formations,id',
             'description' => 'required|string',
             'temps' => 'required|array',
             'titres' => 'required|array',
             'objectifs' => 'required|array',
         ]);
     
   for ($i = 0; $i < count($request->titres); $i++) {
    Catalogue::create([
        'formations_id' => $request->formations_id,
        'description' => $request->description,
        'duree' => $request->temps[$i],
        'module' => $request->titres[$i],
        'objectifs' => $request->objectifs[$i],
    ]);
}

     
         return redirect()->route('catalogue.index')->with('success', 'Le catalogue a été créé avec succès.');
     }
     
     

    public function show($id)
    {
        $catalogue = Catalogue::with('formation')->findOrFail($id);
    
        return view('catalogue.show', compact('catalogue'));
    }


    public function edit($formations_id)
    {
        // Récupérer toutes les formations
        $formations = Formation::all();
        
// Récupérer le catalogue associé à la formations spécifiée
        $modules = Catalogue::where('formations_id', $formations_id)->get();
        
// Récupérer la formations spécifiée
        $formation = Formation::findOrFail($formations_id);
        
        return view('catalogue.edit', compact('modules', 'formation', 'formations'));
    }
    

    public function update(Request $request, $formations_id)
    {
        $request->validate([
            'description' => 'required|string',
            'ids' => 'required|array',
            'temps' => 'required|array',
            'titres' => 'required|array',
            'objectifs' => 'required|array',
        ]);
    
// Mettre à jour les modèles existants
        for ($i = 0; $i < count($request->ids); $i++) {
            $catalogue = Catalogue::find($request->ids[$i]);
            if ($catalogue) {
                $catalogue->update([
                    'description' => $request->description,
                    'duree' => $request->temps[$i],
                    'module' => $request->titres[$i],
                    'objectifs' => $request->objectifs[$i],
                ]);
            }
        }
    
// Ajouter de nouveaux modèles qui n'étaient pas dans la base de données
        for ($i = 0; $i < count($request->temps); $i++) {
            if (!isset($request->ids[$i])) {      
                Catalogue::create([
                    'formations_id' => $formations_id,
                    'description' => $request->description,
                    'duree' => $request->temps[$i],
                    'module' => $request->titres[$i],
                    'objectifs' => $request->objectifs[$i],
                ]);
            }
        }
    
        return redirect()->route('catalogue.index')->with('success', 'Le Contenu du Catalogue a été mis à jour avec succès.');
    }
    
    
    public function destroy(Catalogue $catalogue)
    {
        $catalogue->delete();
        return redirect()->route('catalogue.index')->with('success', 'Le Contenu du Catalogue a été supprimé avec succès.');
    }
}
