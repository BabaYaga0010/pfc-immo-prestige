<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Utilisateur;
use Illuminate\Support\Facades\Hash;
class UtilisateurCnt extends Controller
{
    public function index()
    {
        $utilisateurs = Utilisateur::all();
        return response()->json($utilisateurs);
    }

    public function show($id)
    {
        $utilisateur = Utilisateur::findOrFail($id);
        return response()->json($utilisateur);
    }

    public function store(Request $request)
{
    $request->validate([
        'nom'          => 'required',
        'prenom'       => 'required',
        'email'        => 'required|email|unique:Utilisateur,email',
        'telephone'    => 'required',
        'mot_de_passe' => 'required|min:6',
        'role'         => 'required|in:admin,agent,reception,client',
    ]);

    $utilisateur = Utilisateur::create([
        'nom'          => $request->nom,
        'prenom'       => $request->prenom,
        'email'        => $request->email,
        'telephone'    => $request->telephone,
        'mot_de_passe' => Hash::make($request->mot_de_passe),
        'role'         => $request->role,
    ]);

    return response()->json($utilisateur, 201);
}

public function create()
{
    return view('dashboard.utilisateur-form');
}

public function edit($id)
{
    $utilisateur = Utilisateur::findOrFail($id);
    return view('dashboard.utilisateur-form', compact('utilisateur'));
}

    public function update(Request $request, $id)
{
    $utilisateur = Utilisateur::findOrFail($id);

    $data = $request->only(['nom', 'prenom', 'email', 'telephone', 'role']);

    if ($request->filled('mot_de_passe')) {
        $data['mot_de_passe'] = Hash::make($request->mot_de_passe);
    }

    $utilisateur->update($data);
    return response()->json($utilisateur);
}

    public function destroy($id)
    {
        Utilisateur::findOrFail($id)->delete();
        return response()->json(['message' => 'Supprimé avec succès']);
    }
}