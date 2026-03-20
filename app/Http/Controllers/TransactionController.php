<?php

namespace App\Http\Controllers;

use App\Models\Pret;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {  
        $prets = Pret::orderBy('created_at', 'desc')->get();
        return response()->json($prets);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'n_compte'   => 'required|string|unique:pret_bancaire,n_compte',
            'nom_client' => 'required|string|max:255',
            'nom_banque' => 'required|string|max:255',
            'montant'    => 'required|numeric|min:0',
            'date_pret'  => 'required|date',
            'taux_pret'  => 'required|numeric|min:0|max:100',
        ]);

        $pret = Pret::create($validated);
        return json_encode($pret);
    }

    /**
     * Display the specified resource.
     */
    public function show(Pret $pret)
    {
        return response()->json($pret);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pret $pret)
    {
        $validated = $request->validate([
            'n_compte'   => 'sometimes|required|string|unique:prets,n_compte,' . $pret->id,
            'nom_client' => 'sometimes|required|string|max:255',
            'nom_banque' => 'sometimes|required|string|max:255',
            'montant'    => 'sometimes|required|numeric|min:0',
            'date_pret'  => 'sometimes|required|date',
            'taux_pret'  => 'sometimes|required|numeric|min:0|max:100',
        ]);

        $pret->update($validated);
        return response()->json($pret, 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pret $pret)
    {
        $pret->delete();
        return response()->json(null, 204);
    }
}
