<?php

namespace App\Http\Controllers;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;


use Illuminate\Http\Request;

class RoleController extends Controller
{

    // public function __construct()
    // {
    //  $this->middleware(['permission:list-role|ajouter-role|modifier-role|supprimer-role'],
    //  ["only"=>["index"]]);
    //  $this->middleware(['permission:ajouter-role'],["only"=>["create","store"]]);
    //  $this->middleware(['permission:modifier-role'],["only"=>["edit","update"]]);
    //  $this->middleware(['permission:supprimer-role'],["only"=>["destroy"]]);

    // }

    /**
     * Display a listing of the resource.
     */

     
    public function index()
    {
        $roles = Role::all();
        return view('roles.index', compact('roles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $permissions = Permission::all();
        return view('roles.create', compact('permissions'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            "name" => "required",
        ]);
        $role=Role::create(["name"=>$request->name]);
        $role->syncPermissions($request->permissions);
        return redirect()->route("roles.index")->with("succes");
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $role = Role::with('permissions')->findOrFail($id);
        return view('roles.show', compact('role'));
    }
    

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $role = Role::findOrFail($id); 
        $permissions = Permission::all();
        return view('roles.edit', compact('role', 'permissions')); 
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

           
                $request->validate([
                    'name' => 'required',
                ]);
            
                $role = Role::findOrFail($id);
                $role->update(['name' => $request->name]); 
                $role->syncPermissions($request->permissions); 
            
                return redirect()->route('roles.index')->with('success');
            }    

    /**
     * Remove the specified resource from storage.
     */
   public function destroy(Role $role)
{
    $role->delete();
    return redirect()->route("roles.index")->with("success", "Role deleted successfully");
}

    }

