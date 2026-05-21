@extends('layouts.app')

@section('title', isset($utilisateur) ? 'Modifier utilisateur' : 'Ajouter utilisateur')

@section('content')
<div style="max-width:600px; margin:40px auto; padding:0 20px;">

    <h2 style="color:#1a1a2e; margin-bottom:25px;">
        {{ isset($utilisateur) ? '✏️ Modifier l\'utilisateur' : '➕ Ajouter un utilisateur' }}
    </h2>

    @if($errors->any())
        <div style="background:#fee; border:1px solid #fcc; padding:12px; border-radius:8px; margin-bottom:20px;">
            @foreach($errors->all() as $error)
                <p style="color:#c00; margin:0;">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ isset($utilisateur) ? '/utilisateurs/'.$utilisateur->id : '/utilisateurs' }}"
          style="background:white; padding:30px; border-radius:12px; box-shadow:0 2px 15px rgba(0,0,0,0.08);">
        @csrf
        @if(isset($utilisateur))
            @method('PUT')
        @endif

        <div style="margin-bottom:16px;">
            <label style="display:block; font-size:13px; font-weight:600; color:#888; margin-bottom:6px;">Nom</label>
            <input type="text" name="nom" value="{{ old('nom', $utilisateur->nom ?? '') }}" required
                   style="width:100%; padding:10px 14px; border:2px solid #e0e0e0; border-radius:8px; font-size:14px;">
        </div>

        <div style="margin-bottom:16px;">
            <label style="display:block; font-size:13px; font-weight:600; color:#888; margin-bottom:6px;">Prénom</label>
            <input type="text" name="prenom" value="{{ old('prenom', $utilisateur->prenom ?? '') }}" required
                   style="width:100%; padding:10px 14px; border:2px solid #e0e0e0; border-radius:8px; font-size:14px;">
        </div>

        <div style="margin-bottom:16px;">
            <label style="display:block; font-size:13px; font-weight:600; color:#888; margin-bottom:6px;">Email</label>
            <input type="email" name="email" value="{{ old('email', $utilisateur->email ?? '') }}" required
                   style="width:100%; padding:10px 14px; border:2px solid #e0e0e0; border-radius:8px; font-size:14px;">
        </div>

        <div style="margin-bottom:16px;">
            <label style="display:block; font-size:13px; font-weight:600; color:#888; margin-bottom:6px;">Téléphone</label>
            <input type="text" name="telephone" value="{{ old('telephone', $utilisateur->telephone ?? '') }}" required
                   style="width:100%; padding:10px 14px; border:2px solid #e0e0e0; border-radius:8px; font-size:14px;">
        </div>

        <div style="margin-bottom:16px;">
            <label style="display:block; font-size:13px; font-weight:600; color:#888; margin-bottom:6px;">
                Mot de passe {{ isset($utilisateur) ? '(laisser vide pour ne pas changer)' : '' }}
            </label>
            <input type="password" name="mot_de_passe" {{ isset($utilisateur) ? '' : 'required' }}
                   style="width:100%; padding:10px 14px; border:2px solid #e0e0e0; border-radius:8px; font-size:14px;">
        </div>

        <div style="margin-bottom:24px;">
            <label style="display:block; font-size:13px; font-weight:600; color:#888; margin-bottom:6px;">Rôle</label>
            <select name="role" required
                    style="width:100%; padding:10px 14px; border:2px solid #e0e0e0; border-radius:8px; font-size:14px;">
                @foreach(['admin','agent','reception','client'] as $role)
                    <option value="{{ $role }}"
                        {{ old('role', $utilisateur->role ?? '') == $role ? 'selected' : '' }}>
                        {{ ucfirst($role) }}
                    </option>
                @endforeach
            </select>
        </div>

        <div style="display:flex; gap:10px;">
            <button type="submit"
                    style="background:#1a1a2e; color:white; padding:12px 24px; border:none; border-radius:8px; font-size:14px; cursor:pointer;">
                {{ isset($utilisateur) ? '💾 Enregistrer' : '➕ Ajouter' }}
            </button>
            <a href="/admin/dashboard"
               style="padding:12px 24px; border:2px solid #e0e0e0; border-radius:8px; font-size:14px; text-decoration:none; color:#555;">
                Annuler
            </a>
        </div>
    </form>
</div>
@endsection