<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\FormationPlanning;
use App\Formation;
use App\Site;
use File;

class FormationsPlanningController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $formations_planning = FormationPlanning::paginate(10);
        return view('admin.formations-planning.index', compact('formations_planning'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $sites = Site::all();
        $formations = Formation::all();

        return view("admin.formations-planning.create",compact('sites','formations'));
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
            'formation_id' => 'required',
            'start_date' => 'required|date',
            'end_date' => 'required|date',
            'site_id'  => 'required',
            'image'  => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',

        ]);

     

        $formations_planning = FormationPlanning::create($request->all());
 
        if ($request->file('image')) {
            $path = $request->file('image')->store('public/formations');
            $nameFile = $request->file('image')->hashName();
            $urlTemp = 'storage/formations/'.$nameFile;
            
            FormationPlanning::where('id',$formations_planning->id)->update([
                'image' => $urlTemp
            ]);


            
        }

        return redirect()->route('formations-planning.index')->withSuccess('Une formation a été ajoutée au planning avec succès');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $formations = Formation::all();
        $sites = Site::all();
        $formations_planning = FormationPlanning::where('id',$id)->first();

        if($formations_planning == null){
            abort(404);
        }

          
        return view("admin.formations-planning.edit", compact('formations_planning','formations','sites'));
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
        $formations_planning = FormationPlanning::find($id);
        $file_path = $formations_planning->image;

        if($formations_planning->image){
            $request->validate([
                'formation_id' => 'required',
                'start_date' => 'required|date',
                'end_date' => 'required|date',
                'site_id'  => 'required',
                'image'  => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            ]);
        }
        else{
            $request->validate([
                'formation_id' => 'required',
                'start_date' => 'required|date',
                'end_date' => 'required|date',
                'site_id'  => 'required',
                'image'  => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            ]);
        }

 


        $formations_planning->update($request->all());

        if ($request->file('image')) {
            File::delete($file_path);
            $path = $request->file('image')->store('public/formations');
            $nameFile = $request->file('image')->hashName();
            $urlTemp = 'storage/formations/'.$nameFile;
            
            $formations_planning->update([
                'image' => $urlTemp
            ]);


            
        }


        return redirect()->route('formations-planning.index')->withSuccess('Une formation a été modifiée sur le planning avec succès');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $formations_planning = FormationPlanning::where('id',$id)->first();
  
        $file_path = $formations_planning->image;

        if($formations_planning == null){
            abort(404);
        }
        File::delete($file_path);

        $formations_planning->delete();

        return redirect()->route('formations-planning.index')->withSuccess('Une formation a été supprimée du planning avec succès');
    }
}
