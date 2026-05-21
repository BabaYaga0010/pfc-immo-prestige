<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Utilisateur;
use Illuminate\Support\Facades\Session;

class AuthCnt extends Controller
{
    // Afficher page login
    public function showLogin()
    {
        return view('auth.login');
    }

    // Traiter le login
    public function login(Request $request)
    {
        $request->validate([
            'email'       => 'required|email',
            'mot_de_passe' => 'required',
        ]);

        $utilisateur = Utilisateur::where('email', $request->email)->first();

        if (!$utilisateur || !Hash::check($request->mot_de_passe, $utilisateur->mot_de_passe)) {
            return back()->withErrors(['email' => 'Email ou mot de passe incorrect']);
        }

        Session::put('user_id', $utilisateur->id);
        Session::put('user_nom', $utilisateur->nom);
        Session::put('user_role', $utilisateur->role);

        // Rediriger selon le rôle
        return match($utilisateur->role) {
            'admin'     => redirect('/admin/dashboard'),
            'agent'     => redirect('/agent/dashboard'),
            'reception' => redirect('/reception/dashboard'),
            'client'    => redirect('/client/dashboard'),
            default     => redirect('/'),
        };
    }

    // Logout
    public function logout()
    {
        Session::flush();
        return redirect('/login');
        }
    // Afficher page register
public function showRegister()
{
    return view('auth.register');
}

// Traiter le register
public function register(Request $request)
{
    $request->validate([
        'nom'          => 'required',
        'prenom'       => 'required',
        'email'        => 'required|email',
        'telephone'    => 'required',
        'mot_de_passe' => 'required|min:6',
    ]);

    // Vérifier si email existe déjà
    $exists = Utilisateur::where('email', $request->email)->first();
    if ($exists) {
        return back()->withErrors(['email' => 'Cet email est déjà utilisé.']);
    }

    // Créer le client
    Utilisateur::create([
        'nom'          => $request->nom,
        'prenom'       => $request->prenom,
        'email'        => $request->email,
        'telephone'    => $request->telephone,
        'mot_de_passe' => Hash::make($request->mot_de_passe),
        'role'         => 'client',
    ]);

    // Connecter automatiquement
    $user = Utilisateur::where('email', $request->email)->first();
    Session::put('user_id', $user->id);
    Session::put('user_nom', $user->nom);
    Session::put('user_role', $user->role);

    return redirect('/client/dashboard')
        ->with('success', 'Compte créé avec succès !');
}

        }