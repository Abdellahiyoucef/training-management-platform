<?php

namespace App\Http\Controllers\admin;

use App\Formation;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class FormationsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $formations = Formation::orderBy("created_at", "desc")->paginate(10);
        return view("admin.formations.index", compact('formations'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view("admin.formations.create");
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|unique:formations|max:255',
            'description' => 'required',
            'type' => 'required',
            // 'photo' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        ]);

        $request->merge([
            'slug' => Str::slug($request->title, '-')
        ]);

        $modules = '[';
        for ($i = 0; $i < count($request->temps); $i++) {
            if ($i == 0)
                $modules .= '{"time":"' . $request->temps[$i] . '","titre":"' . $request->titres[$i] . '" ,"objectif":"' . str_replace("\"", "'", $request->objectifs[$i]) . '"}';
            else
                $modules .= ',{"time":"' . $request->temps[$i] . '","titre":"' . $request->titres[$i] . '" ,"objectif":"' . str_replace("\"", "'", $request->objectifs[$i]) . '"}';
        }

        $modules .= ']';

        $request->merge([
            'modules' => $modules
        ]);

        $formation = Formation::create($request->all());
        return redirect()->route('formations.index')->withSuccess(' Evenement a été créé avec succès');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $formation = Formation::find($id);

        if ($formation == null) {
            abort(404);
        }

        return view("admin.formations.show",compact('formation'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $formation = Formation::find($id);

        if ($formation == null) {
            abort(404);
        }

        return view("admin.formations.edit" ,compact('formation'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {

        $formation = Formation::find($id);

        $request->validate([
            'title' => "required|unique:formations,title,$id|max:255",
            'description' => 'required',
            'type' => 'required',
        ]);


        $request->merge([
            'slug' => Str::slug($request->title, '-'),
        ]);

        $modules = '[';
        for ($i = 0; $i < count($request->temps); $i++) {
            if ($i == 0)
                $modules .= '{"time":"' . $request->temps[$i] . '","titre":"' . $request->titres[$i] . '" ,"objectif":"' . str_replace("\"", "'", $request->objectifs[$i]) . '"}';
            else
                $modules .= ',{"time":"' . $request->temps[$i] . '","titre":"' . $request->titres[$i] . '" ,"objectif":"' . str_replace("\"", "'", $request->objectifs[$i]) . '"}';
        }

        $modules .= ']';

        $request->merge([
            'modules' => $modules
        ]);

        $formation->update($request->all());

        return redirect()->route('formations.show', $id)->withSuccess('La formation a été modifiée avec succès');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $formation = Formation::find($id);

        if ($formation == null) {
            abort(404);
        }

        $formation->delete();

        return redirect()->route('formations.index')->withSuccess('la formation a été supprimée avec succès');
    }
}
