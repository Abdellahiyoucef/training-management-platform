<?php
namespace App\Http\Controllers;

use App\Models\Catalogue;
use Illuminate\Http\Request;

class CatalogueController extends Controller
{
    public function index()
    {
        $catalogues = Catalogue::paginate(1);
        return view('catalogue.index', compact('catalogues'));
    }

    public function create()
    {
        return view('catalogue.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom_modul' => 'required|string|max:255',
            'description' => 'required|string|max:1000',
        ]);

        Catalogue::create($request->all());

        return redirect()->route('catalogue.index')->with('success');
    }
     /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    public function edit(Catalogue $catalogue)
    {
        return view('catalogue.edit', compact('catalogue'));
    }

    public function update(Request $request, Catalogue $catalogue)
    {
        $request->validate([
            'nom_modul' => 'required|string|max:255',
            'description' => 'required|string|max:1000',
        ]);

        $catalogue->update($request->all());

        return redirect()->route('catalogue.index')->with('success', 'Catalogue content updated successfully.');
    }

    public function destroy(Catalogue $catalogue)
    {
        $catalogue->delete();
        return redirect()->route('catalogue.index')->with('success', 'Catalogue content deleted successfully.');
    }
}
