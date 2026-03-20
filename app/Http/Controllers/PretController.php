<?php

namespace App\Http\Controllers;

use App\Models\Pret;
use Illuminate\Http\Request;

class PretController extends Controller
{
    /**
     * Afficher la liste des prêts.
     */
    public function index()
    {
        $prets = Pret::orderBy('created_at', 'desc')->get();
        return response()->json($prets);
    }

    /**
     * Créer un nouveau prêt.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'n_compte'   => 'required|string|unique:pret_bancaire,n_compte',
                'nom_client' => 'required|string|max:255',
                'nom_banque' => 'required|string|max:255',
                'montant'    => 'required|numeric|min:0',
                'date_pret'  => 'required|date',
                'taux_pret'  => 'required|numeric|min:0|max:100',
            ]);
            $pret = Pret::create($validated);
            return response()->json($pret, 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        }
    }

    /**
     * Afficher un prêt spécifique.
     */
    public function show(Pret $pret)
    {
        return response()->json($pret);
    }

    /**
     * Mettre à jour un prêt existant.
     */
    public function update(Request $request, Pret $pret)
    {
        $validated = $request->validate([
            'n_compte'   => 'sometimes|required|string|unique:pret_bancaire,n_compte,' . $pret->id,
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
     * Supprimer un prêt.
     */
    public function destroy(Pret $pret)
    {
        $pret->delete();
        return response()->json(['supprimer' => 'ok'], 200);
    }
}