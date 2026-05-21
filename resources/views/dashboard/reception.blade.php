<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Réception — Immo Prestige</title>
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
            grid-template-columns: repeat(4, 1fr);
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
        .stat-icon.red { background: #fdecea; }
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

        .btn-confirmer {
            background: #27ae60;
            color: white;
            padding: 6px 14px;
            border-radius: 6px;
            font-size: 12px;
            border: none;
            cursor: pointer;
            margin-right: 5px;
            transition: opacity 0.3s;
        }

        .btn-confirmer:hover { opacity: 0.8; }

        .btn-annuler {
            background: #e74c3c;
            color: white;
            padding: 6px 14px;
            border-radius: 6px;
            font-size: 12px;
            border: none;
            cursor: pointer;
            transition: opacity 0.3s;
        }

        .btn-annuler:hover { opacity: 0.8; }

        .btn-terminer {
            background: #888;
            color: white;
            padding: 6px 14px;
            border-radius: 6px;
            font-size: 12px;
            border: none;
            cursor: pointer;
            transition: opacity 0.3s;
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
    </style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="sidebar-logo">
        <h2>Immo <span>Prestige</span></h2>
        <p>Espace Réception</p>
    </div>

    <div class="sidebar-menu">
        <div class="menu-section">Navigation</div>
        <button class="menu-item active" onclick="showTab('attente')">
            ⏳ En attente
        </button>
        <button class="menu-item" onclick="showTab('tous')">
            📅 Tous les RDV
        </button>
        <div class="menu-section">Site</div>
        <a href="/" class="menu-item">🌐 Voir le site</a>
    </div>

    <div class="sidebar-footer">
        <div class="user-info">
            <div class="user-avatar">
                {{ strtoupper(substr(session('user_nom', 'R'), 0, 1)) }}
            </div>
            <div>
                <div class="user-name">{{ session('user_nom') }}</div>
                <div class="user-role">Réception</div>
            </div>
        </div>
        <a href="/logout" class="btn-logout">🚪 Déconnexion</a>
    </div>
</div>

<!-- MAIN -->
<div class="main">
    <div class="topbar">
        <div>
            <h1>Gestion des Rendez-vous</h1>
            <p>{{ now()->format('d/m/Y') }}</p>
        </div>
    </div>

    <div class="content">

        @if(session('success'))
            <div class="alert-success">✅ {{ session('success') }}</div>
        @endif

        <!-- STATS -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon gold">📅</div>
                <div class="stat-info">
                    <div class="number">{{ $totalRdv }}</div>
                    <div class="label">Total RDV</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon blue">⏳</div>
                <div class="stat-info">
                    <div class="number">{{ $rdvAttente }}</div>
                    <div class="label">En attente</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon green">✅</div>
                <div class="stat-info">
                    <div class="number">{{ $rdvConfirmes }}</div>
                    <div class="label">Confirmés</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon red">❌</div>
                <div class="stat-info">
                    <div class="number">{{ $rdvAnnules }}</div>
                    <div class="label">Annulés</div>
                </div>
            </div>
        </div>

        <!-- TABS -->
        <div class="tabs">
            <button class="tab-btn active" onclick="showTab('attente')">⏳ En attente ({{ $rdvAttente }})</button>
            <button class="tab-btn" onclick="showTab('tous')">📅 Tous les RDV</button>
        </div>

        <!-- TAB EN ATTENTE -->
        <div id="tab-attente" class="tab-content active">
            <div class="section-card">
                <div class="section-header">
                    <h2>⏳ Rendez-vous en attente de confirmation</h2>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Client</th>
                            <th>Bien</th>
                            <th>Date</th>
                            <th>Heure</th>
                            <th>Agent</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rdvEnAttente as $rdv)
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
                                @if($rdv->agent)
                                    {{ $rdv->agent->nom }}
                                @else — @endif
                            </td>
                            <td>
                                <!-- Confirmer -->
                                <form method="POST" action="/rendezvous/{{ $rdv->idRdv }}" style="display:inline;">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="statut" value="confirme">
                                    <input type="hidden" name="id_reception" value="{{ session('user_id') }}">
                                    <button type="submit" class="btn-confirmer">✅ Confirmer</button>
                                </form>
                                <!-- Annuler -->
                                <form method="POST" action="/rendezvous/{{ $rdv->idRdv }}" style="display:inline;">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="statut" value="annule">
                                    <input type="hidden" name="id_reception" value="{{ session('user_id') }}">
                                    <button type="submit" class="btn-annuler"
                                        onclick="return confirm('Annuler ce RDV ?')">❌ Annuler</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="empty">
                                ✅ Aucun rendez-vous en attente
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- TAB TOUS -->
        <div id="tab-tous" class="tab-content">
            <div class="section-card">
                <div class="section-header">
                    <h2>📅 Tous les Rendez-vous</h2>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Client</th>
                            <th>Bien</th>
                            <th>Date</th>
                            <th>Heure</th>
                            <th>Agent</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tousRdv as $rdv)
                        <tr>
                            <td>
                                @if($rdv->client)
                                    {{ $rdv->client->nom }} {{ $rdv->client->prenom }}
                                @else — @endif
                            </td>
                            <td>
                                @if($rdv->bien)
                                    {{ $rdv->bien->titre }}
                                @else — @endif
                            </td>
                            <td>{{ \Carbon\Carbon::parse($rdv->dateRdv)->format('d/m/Y') }}</td>
                            <td>{{ substr($rdv->heur, 0, 5) }}</td>
                            <td>
                                @if($rdv->agent)
                                    {{ $rdv->agent->nom }}
                                @else — @endif
                            </td>
                            <td>
                                <span class="badge badge-{{ $rdv->statut }}">
                                    @if($rdv->statut == 'en_attente') ⏳ En attente
                                    @elseif($rdv->statut == 'confirme') ✅ Confirmé
                                    @elseif($rdv->statut == 'annule') ❌ Annulé
                                    @elseif($rdv->statut == 'termine') 🏁 Terminé
                                    @endif
                                </span>
                            </td>
                            <td>
                                @if($rdv->statut == 'confirme')
                                <form method="POST" action="/rendezvous/{{ $rdv->idRdv }}" style="display:inline;">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="statut" value="termine">
                                    <button type="submit" class="btn-terminer">🏁 Terminer</button>
                                </form>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="7" class="empty">Aucun rendez-vous</td></tr>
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