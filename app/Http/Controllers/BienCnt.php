<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bien;
use App\Models\Utilisateur;

class BienCnt extends Controller
{
    public function index()
    {
        $biens = Bien::orderBy('idBiens', 'desc')->get();
        return response()->json($biens);
    }

    public function create()
    {
        $agents = Utilisateur::where('role', 'agent')->get();
        return view('dashboard.bien-form', compact('agents'));
    }

    public function store(Request $request)
    {
    $request->validate([
        'titre'     => 'required',
        'categorie' => 'required',
        'prix'      => 'required|numeric',
        'adresse'   => 'required',
        'type'      => 'required|in:vente,location',
    ]);

    $bien = Bien::create($request->only([
        'titre', 'description', 'prix',
        'adresse', 'categorie', 'id_agent'
    ]));

    \App\Models\Annonce::create([
        'datePublication' => now()->format('Y-m-d'),
        'type'            => $request->type,
        'disponible'      => false,
        'statut'          => 'en_attente',
        'id_admin'        => session('user_id'),
        'id_biens'        => $bien->idBiens,
    ]);

    return redirect('/biens/'.$bien->idBiens.'/images')
        ->with('success', 'Bien ajouté ! Ajoutez maintenant les photos.');
    }

    public function show($id)
    {
        $bien = Bien::with('agent', 'images')->findOrFail($id);
        $images = \App\Models\Image::where('id_biens', $id)->get();
        $similaires = Bien::where('categorie', $bien->categorie)
                          ->where('idBiens', '!=', $id)
                          ->take(3)
                          ->get();
        return view('bien-detail', compact('bien', 'images', 'similaires'));
    }

    public function edit($id)
    {
        $bien = Bien::findOrFail($id);
        $agents = Utilisateur::where('role', 'agent')->get();
        return view('dashboard.bien-form', compact('bien', 'agents'));
    }

    public function update(Request $request, $id)
    {
        $bien = Bien::findOrFail($id);
        $bien->update($request->all());
        return redirect('/admin/dashboard')
            ->with('success', 'Bien modifié avec succès !');
    }

    public function destroy($id)
    {
    $bien = Bien::with('images')->findOrFail($id);

    // Supprimer les fichiers images du disque
    foreach ($bien->images as $image) {
        $path = public_path($image->chemin);
        if (file_exists($path)) {
            unlink($path);
        }
    }

    // Supprimer l'annonce liée
    \App\Models\Annonce::where('id_biens', $id)->delete();

    // Supprimer les images en BDD
    \App\Models\Image::where('id_biens', $id)->delete();

    // Supprimer les RDV liés
    \App\Models\RendezVous::where('id_biens', $id)->delete();

    // Supprimer le bien
    $bien->delete();

    return redirect('/admin/dashboard')->with('success', 'Bien supprimé avec succès !');
    }
}