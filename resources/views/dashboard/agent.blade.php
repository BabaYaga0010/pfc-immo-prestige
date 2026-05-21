<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Agent — Immo Prestige</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #f0f2f5; display: flex; }

        .sidebar {
            width: 260px;
            min-height: 100vh;
            background: #1a1a2e;
            position: fixed;
            top: 0; left: 0;
            display: flex;
            flex-direction: column;
        }

        .sidebar-logo {
            padding: 25px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .sidebar-logo h2 { color: white; font-size: 20px; font-weight: 700; }
        .sidebar-logo h2 span { color: #c9a84c; }
        .sidebar-logo p { color: #888; font-size: 12px; margin-top: 4px; }

        .sidebar-menu { padding: 20px 0; flex: 1; }

        .menu-section {
            padding: 8px 20px;
            color: #555;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 10px;
        }

        .menu-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 20px;
            color: #aaa;
            text-decoration: none;
            font-size: 14px;
            transition: all 0.3s;
            cursor: pointer;
            border: none;
            background: none;
            width: 100%;
        }

        .menu-item:hover, .menu-item.active {
            background: rgba(201,168,76,0.15);
            color: #c9a84c;
            border-left: 3px solid #c9a84c;
        }

        .sidebar-footer {
            padding: 20px;
            border-top: 1px solid rgba(255,255,255,0.1);
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            background: #c9a84c;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 16px;
        }

        .user-name { color: white; font-size: 14px; font-weight: 600; }
        .user-role { color: #888; font-size: 12px; }

        .btn-logout {
            display: block;
            width: 100%;
            padding: 10px;
            background: rgba(255,255,255,0.05);
            color: #aaa;
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 8px;
            text-align: center;
            text-decoration: none;
            font-size: 13px;
            transition: all 0.3s;
        }

        .btn-logout:hover { background: #c0392b; color: white; }

        .main { margin-left: 260px; flex: 1; min-height: 100vh; }

        .topbar {
            background: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 1px 10px rgba(0,0,0,0.08);
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .topbar h1 { font-size: 20px; color: #1a1a2e; font-weight: 700; }
        .topbar p { color: #888; font-size: 13px; margin-top: 2px; }

        .content { padding: 30px; }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 24px;
            display: flex;
            align-items: center;
            gap: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .stat-icon {
            width: 56px;
            height: 56px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .stat-icon.gold { background: #fef9e7; }
        .stat-icon.green { background: #eafaf1; }
        .stat-icon.blue { background: #e8f4fd; }

        .stat-info .number { font-size: 28px; font-weight: 700; color: #1a1a2e; }
        .stat-info .label { font-size: 13px; color: #888; margin-top: 3px; }

        .section-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 25px;
            overflow: hidden;
        }

        .section-header {
            padding: 20px 25px;
            border-bottom: 1px solid #f0f0f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .section-header h2 { font-size: 16px; font-weight: 700; color: #1a1a2e; }

        .btn-add {
            background: #c9a84c;
            color: white;
            padding: 8px 18px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }

        table { width: 100%; border-collapse: collapse; }

        th {
            background: #f8f9fa;
            padding: 12px 20px;
            text-align: left;
            font-size: 12px;
            font-weight: 600;
            color: #888;
            text-transform: uppercase;
        }

        td {
            padding: 14px 20px;
            border-bottom: 1px solid #f5f5f5;
            font-size: 14px;
            color: #333;
        }

        tr:last-child td { border-bottom: none; }
        tr:hover td { background: #fafafa; }

        .badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-en_attente { background: #fef9e7; color: #f39c12; }
        .badge-confirme { background: #eafaf1; color: #27ae60; }
        .badge-annule { background: #fdecea; color: #c0392b; }
        .badge-termine { background: #f0f0f0; color: #888; }

        .btn-edit {
            background: #3498db;
            color: white;
            padding: 5px 12px;
            border-radius: 5px;
            font-size: 12px;
            text-decoration: none;
            margin-right: 5px;
        }

        .btn-photos {
            background: #27ae60;
            color: white;
            padding: 5px 12px;
            border-radius: 5px;
            font-size: 12px;
            text-decoration: none;
        }

        .empty {
            text-align: center;
            padding: 40px;
            color: #aaa;
            font-size: 14px;
        }

        .alert-success {
            background: #eafaf1;
            color: #27ae60;
            padding: 12px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #27ae60;
        }

        .tabs {
            display: flex;
            gap: 5px;
            margin-bottom: 25px;
            background: white;
            padding: 8px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .tab-btn {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            color: #888;
            background: none;
            transition: all 0.3s;
        }

        .tab-btn.active { background: #1a1a2e; color: white; }
        .tab-content { display: none; }
        .tab-content.active { display: block; }

        .bien-photo {
            width: 60px;
            height: 50px;
            object-fit: cover;
            border-radius: 6px;
        }

        .bien-photo-placeholder {
            width: 60px;
            height: 50px;
            background: #f0f0f0;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }
    </style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="sidebar-logo">
        <h2>Immo <span>Prestige</span></h2>
        <p>Espace Agent</p>
    </div>

    <div class="sidebar-menu">
        <div class="menu-section">Navigation</div>
        <button class="menu-item active" onclick="showTab('biens')">
            🏠 Mes Biens
        </button>
        <button class="menu-item" onclick="showTab('rdv')">
            📅 Mes Rendez-vous
        </button>

        <div class="menu-section">Actions</div>
        <a href="/biens/create" class="menu-item">➕ Ajouter un bien</a>

        <div class="menu-section">Site</div>
        <a href="/" class="menu-item">🌐 Voir le site</a>
    </div>

    <div class="sidebar-footer">
        <div class="user-info">
            <div class="user-avatar">
                {{ strtoupper(substr(session('user_nom', 'A'), 0, 1)) }}
            </div>
            <div>
                <div class="user-name">{{ session('user_nom') }}</div>
                <div class="user-role">Agent Immobilier</div>
            </div>
        </div>
        <a href="/logout" class="btn-logout">🚪 Déconnexion</a>
    </div>
</div>

<!-- MAIN -->
<div class="main">
    <div class="topbar">
        <div>
            <h1>Espace Agent</h1>
            <p>Bienvenue {{ session('user_nom') }} !</p>
        </div>
        <div style="color:#888; font-size:13px;">
            {{ now()->format('d/m/Y') }}
        </div>
    </div>

    <div class="content">

        @if(session('success'))
            <div class="alert-success">✅ {{ session('success') }}</div>
        @endif

        <!-- STATS -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon gold">🏠</div>
                <div class="stat-info">
                    <div class="number">{{ $totalBiens }}</div>
                    <div class="label">Mes Biens</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon blue">📅</div>
                <div class="stat-info">
                    <div class="number">{{ $totalRdv }}</div>
                    <div class="label">Mes RDV</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon green">✅</div>
                <div class="stat-info">
                    <div class="number">{{ $rdvConfirmes }}</div>
                    <div class="label">RDV Confirmés</div>
                </div>
            </div>
        </div>

        <!-- TABS -->
        <div class="tabs">
            <button class="tab-btn active" onclick="showTab('biens')">🏠 Mes Biens ({{ $totalBiens }})</button>
            <button class="tab-btn" onclick="showTab('rdv')">📅 Mes RDV ({{ $totalRdv }})</button>
        </div>

        <!-- TAB BIENS -->
        <div id="tab-biens" class="tab-content active">
            <div class="section-card">
                <div class="section-header">
                    <h2>🏠 Mes Biens</h2>
                    <a href="/biens/create" class="btn-add">+ Ajouter un bien</a>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Photo</th>
                            <th>Titre</th>
                            <th>Catégorie</th>
                            <th>Prix</th>
                            <th>Adresse</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($biens as $bien)
                        <tr>
                            <td>
                                @php $img = \App\Models\Image::where('id_biens', $bien->idBiens)->first(); @endphp
                                @if($img)
                                    <img src="/{{ $img->chemin }}" class="bien-photo">
                                @else
                                    <div class="bien-photo-placeholder">🏠</div>
                                @endif
                            </td>
                            <td>{{ $bien->titre }}</td>
                            <td>{{ ucfirst($bien->categorie) }}</td>
                            <td>{{ number_format($bien->prix, 0, ',', ' ') }} MAD</td>
                            <td>{{ $bien->adresse }}</td>
                            <td>
                                <a href="/biens/{{ $bien->idBiens }}/edit" class="btn-edit">✏️ Edit</a>
                                <a href="/biens/{{ $bien->idBiens }}/images" class="btn-photos">📸 Photos</a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="empty">
                                Aucun bien — <a href="/biens/create" style="color:#c9a84c;">Ajouter un bien</a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- TAB RDV -->
        <div id="tab-rdv" class="tab-content">
            <div class="section-card">
                <div class="section-header">
                    <h2>📅 Mes Rendez-vous</h2>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Client</th>
                            <th>Bien</th>
                            <th>Date</th>
                            <th>Heure</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rendezvous as $rdv)
                        <tr>
                            <td>
                                @if($rdv->client)
                                    👤 {{ $rdv->client->nom }} {{ $rdv->client->prenom }}
                                    <br><small style="color:#888;">{{ $rdv->client->telephone }}</small>
                                @else — @endif
                            </td>
                            <td>
                                @if($rdv->bien)
                                    🏠 {{ $rdv->bien->titre }}
                                @else — @endif
                            </td>
                            <td>{{ \Carbon\Carbon::parse($rdv->dateRdv)->format('d/m/Y') }}</td>
                            <td>{{ substr($rdv->heur, 0, 5) }}</td>
                            <td>
                                <span class="badge badge-{{ $rdv->statut }}">
                                    @if($rdv->statut == 'en_attente') ⏳ En attente
                                    @elseif($rdv->statut == 'confirme') ✅ Confirmé
                                    @elseif($rdv->statut == 'annule') ❌ Annulé
                                    @elseif($rdv->statut == 'termine') 🏁 Terminé
                                    @endif
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="empty">Aucun rendez-vous</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<script>
function showTab(name) {
    document.querySelectorAll('.tab-content').forEach(t => t.classList.remove('active'));
    document.querySelectorAll('.tab-btn').forEach(t => t.classList.remove('active'));
    document.querySelectorAll('.menu-item').forEach(t => t.classList.remove('active'));
    document.getElementById('tab-' + name)?.classList.add('active');
}
</script>

</body>
</html>