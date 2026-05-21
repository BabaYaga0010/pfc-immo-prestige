<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Annonce;

class AnnonceCnt extends Controller
{
    public function index()
    {
        $annonces = Annonce::all();
        return response()->json($annonces);
    }

    public function show($id)
    {
        $annonce = Annonce::findOrFail($id);
        return response()->json($annonce);
    }

    public function store(Request $request)
    {
        $request->validate([
            'type'     => 'required|in:vente,location',
            'id_biens' => 'required|exists:Biens,idBiens',
            'id_admin' => 'required|exists:Utilisateur,id',
        ]);

        $annonce = Annonce::create($request->only([
            'datePublication', 'type', 'disponible',
            'id_admin', 'id_biens', 'statut'
        ]));

        return response()->json($annonce, 201);
    }

    public function update(Request $request, $id)
    {
        $annonce = Annonce::findOrFail($id);

        $annonce->update($request->only([
            'datePublication', 'type', 'disponible',
            'id_admin', 'id_biens', 'statut'
        ]));

        return response()->json($annonce);
    }

    public function destroy($id)
    {
        Annonce::findOrFail($id)->delete();
        return response()->json(['message' => 'Supprimé avec succès']);
    }

    public function create() { }
    public function edit($id) { }
}