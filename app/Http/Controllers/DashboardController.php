<?php
namespace App\Http\Controllers;

        use App\Models\Formation;
        use App\Models\Catalogue;
        use App\Models\Planning;
        use Illuminate\Http\Request;
        use App\Models\User;

        class DashboardController extends Controller
        {
            public function index()
            {
                $formationsCount = Formation::count();//Calculer le nombre de formations.
                $cataloguesCount = Catalogue::count();
                $planningsCount = Planning::count();
                $usersCount = User::count();
        
                return view('dashboard', compact('formationsCount', 'cataloguesCount', 'planningsCount','usersCount'));
            }
        
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
