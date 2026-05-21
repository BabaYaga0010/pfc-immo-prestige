<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RendezVous;

class RendezVousCnt extends Controller
{
    public function index()
    {
        $rdvs = RendezVous::all();
        return response()->json($rdvs);
    }

    public function create()
    {
        return view('dashboard.rendezvous-form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'dateRdv'   => 'required|date|after_or_equal:today',
            'heur'      => 'required',
            'id_client' => 'required|exists:Utilisateur,id',
            'id_agent'  => 'required|exists:Utilisateur,id',
            'id_biens'  => 'required|exists:Biens,idBiens',
        ]);

        RendezVous::create([
            'dateRdv'   => $request->dateRdv,
            'heur'      => $request->heur,
            'statut'    => 'en_attente',
            'id_client' => $request->id_client,
            'id_agent'  => $request->id_agent,
            'id_biens'  => $request->id_biens,
        ]);

        return redirect()->back()->with('rdv_success', true);
    }

    public function show($id)
    {
        $rdv = RendezVous::findOrFail($id);
        return response()->json($rdv);
    }

    public function edit($id)
    {
        $rdv = RendezVous::with(['client', 'agent', 'bien'])->findOrFail($id);
        return view('dashboard.rendezvous-edit', compact('rdv'));
    }

    public function update(Request $request, $id)
    {
        $rdv = RendezVous::findOrFail($id);
        $rdv->update($request->only(['statut', 'id_reception']));
        return redirect()->back()->with('success', 'Rendez-vous mis à jour !');
    }

    public function destroy($id)
    {
        RendezVous::findOrFail($id)->delete();
        return response()->json(['message' => 'Supprimé avec succès']);
    }
}