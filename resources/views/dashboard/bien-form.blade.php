<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($bien) ? 'Modifier' : 'Ajouter' }} un Bien — Immo Prestige</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #f0f2f5; display: flex; }

        .sidebar {
            width: 260px;
            min-height: 100vh;
            background: #1a1a2e;
            position: fixed;
            top: 0; left: 0;
        }

        .sidebar-logo {
            padding: 25px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .sidebar-logo h2 { color: white; font-size: 20px; font-weight: 700; }
        .sidebar-logo h2 span { color: #c9a84c; }
        .sidebar-logo p { color: #888; font-size: 12px; margin-top: 4px; }

        .menu-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 20px;
            color: #aaa;
            text-decoration: none;
            font-size: 14px;
            transition: all 0.3s;
        }

        .menu-item:hover {
            background: rgba(201,168,76,0.15);
            color: #c9a84c;
            border-left: 3px solid #c9a84c;
        }

        .menu-section {
            padding: 8px 20px;
            color: #555;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 10px;
        }

        .main { margin-left: 260px; flex: 1; min-height: 100vh; }

        .topbar {
            background: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 1px 10px rgba(0,0,0,0.08);
        }

        .topbar h1 { font-size: 20px; color: #1a1a2e; font-weight: 700; }

        .breadcrumb { font-size: 13px; color: #888; }
        .breadcrumb a { color: #c9a84c; text-decoration: none; }

        .content { padding: 30px; }

        .form-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            overflow: hidden;
        }

        .form-header {
            padding: 20px 30px;
            border-bottom: 1px solid #f0f0f0;
            background: linear-gradient(135deg, #1a1a2e, #0f3460);
            color: white;
        }

        .form-header h2 { font-size: 18px; font-weight: 700; }
        .form-header p { font-size: 13px; color: #aaa; margin-top: 4px; }

        .form-body { padding: 30px; }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-group { display: flex; flex-direction: column; gap: 8px; }
        .form-group.full { grid-column: 1 / -1; }

        label {
            font-size: 13px;
            font-weight: 600;
            color: #555;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        input, select, textarea {
            padding: 12px 16px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            font-family: 'Segoe UI', sans-serif;
            transition: border-color 0.3s;
            outline: none;
            width: 100%;
        }

        input:focus, select:focus, textarea:focus { border-color: #c9a84c; }

        textarea { resize: vertical; min-height: 120px; }

        .form-footer {
            padding: 20px 30px;
            border-top: 1px solid #f0f0f0;
            display: flex;
            gap: 15px;
            justify-content: flex-end;
        }

        .btn-submit {
            padding: 12px 30px;
            background: #c9a84c;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: opacity 0.3s;
        }

        .btn-submit:hover { opacity: 0.9; }

        .btn-cancel {
            padding: 12px 30px;
            background: #f5f5f5;
            color: #555;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
        }

        .btn-cancel:hover { background: #e0e0e0; }

        .alert-success {
            background: #eafaf1;
            color: #27ae60;
            padding: 12px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #27ae60;
            font-size: 14px;
        }

        .alert-error {
            background: #fdecea;
            color: #c0392b;
            padding: 12px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #c0392b;
            font-size: 14px;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-logo">
        <h2>Immo <span>Prestige</span></h2>
        <p>Panel d'administration</p>
    </div>
    <div style="padding: 20px 0;">
        <div class="menu-section">Principal</div>
        <a href="/admin/dashboard" class="menu-item">📊 Vue d'ensemble</a>
        <div class="menu-section">Gestion</div>
        <a href="/admin/dashboard" class="menu-item" style="color:#c9a84c; border-left: 3px solid #c9a84c;">🏠 Biens</a>
        <a href="/admin/dashboard" class="menu-item">📢 Annonces</a>
        <a href="/admin/dashboard" class="menu-item">👥 Utilisateurs</a>
        <a href="/admin/dashboard" class="menu-item">📅 Rendez-vous</a>
        <div class="menu-section">Site</div>
        <a href="/" class="menu-item">🌐 Voir le site</a>
    </div>
</div>

<div class="main">
    <div class="topbar">
        <div>
            <h1>{{ isset($bien) ? 'Modifier le Bien' : 'Ajouter un Bien' }}</h1>
            <div class="breadcrumb">
                <a href="/admin/dashboard">Dashboard</a> →
                {{ isset($bien) ? 'Modifier' : 'Ajouter un bien' }}
            </div>
        </div>
    </div>

    <div class="content">

        @if(session('success'))
            <div class="alert-success">✅ {{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="alert-error">
                ❌ {{ $errors->first() }}
            </div>
        @endif

        <div class="form-card">
            <div class="form-header">
                <h2>{{ isset($bien) ? '✏️ Modifier le bien #'.$bien->idBiens : '🏠 Nouveau Bien Immobilier' }}</h2>
                <p>Remplissez tous les champs pour {{ isset($bien) ? 'modifier' : 'ajouter' }} le bien</p>
            </div>

            <form method="POST" action="{{ isset($bien) ? '/biens/'.$bien->idBiens : '/biens' }}">
                @csrf
                @if(isset($bien))
                    @method('PUT')
                @endif

                <div class="form-body">
                    <div class="form-grid">

                        <div class="form-group full">
                            <label>Titre du bien *</label>
                            <input type="text" name="titre"
                                   value="{{ isset($bien) ? $bien->titre : old('titre') }}"
                                   placeholder="Ex: Villa Luxe avec piscine — Rabat"
                                   required>
                        </div>

                        <div class="form-group">
                            <label>Catégorie *</label>
                            <select name="categorie" required>
                                <option value="">-- Choisir --</option>
                                @foreach(['villa','appartement','terrain','bureau','commercial','riad'] as $cat)
                                    <option value="{{ $cat }}"
                                        {{ (isset($bien) && $bien->categorie == $cat) || old('categorie') == $cat ? 'selected' : '' }}>
                                        {{ ucfirst($cat) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Type d'annonce *</label>
                            <select name="type" required>
                                <option value="">-- Choisir --</option>
                                <option value="vente"    {{ old('type', $bien->annonce->type ?? '') == 'vente'    ? 'selected' : '' }}>Vente</option>
                                <option value="location" {{ old('type', $bien->annonce->type ?? '') == 'location' ? 'selected' : '' }}>Location</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Prix (MAD) *</label>
                            <input type="number" name="prix"
                                   value="{{ isset($bien) ? $bien->prix : old('prix') }}"
                                   placeholder="Ex: 1500000"
                                   required>
                        </div>

                        <div class="form-group">
                            <label>Agent responsable</label>
                            <select name="id_agent">
                                <option value="">-- Choisir un agent --</option>
                                @foreach($agents as $agent)
                                    <option value="{{ $agent->id }}"
                                        {{ (isset($bien) && $bien->id_agent == $agent->id) ? 'selected' : '' }}>
                                        {{ $agent->nom }} {{ $agent->prenom }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group full">
                            <label>Adresse *</label>
                            <input type="text" name="adresse"
                                   value="{{ isset($bien) ? $bien->adresse : old('adresse') }}"
                                   placeholder="Ex: Hay Riad, Rabat"
                                   required>
                        </div>

                        <div class="form-group full">
                            <label>Description</label>
                            <textarea name="description"
                                      placeholder="Décrivez le bien en détail...">{{ isset($bien) ? $bien->description : old('description') }}</textarea>
                        </div>

                    </div>
                </div>

                <div class="form-footer">
                    <a href="/admin/dashboard" class="btn-cancel">Annuler</a>
                    <button type="submit" class="btn-submit">
                        {{ isset($bien) ? '💾 Modifier' : '➕ Ajouter le bien' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>