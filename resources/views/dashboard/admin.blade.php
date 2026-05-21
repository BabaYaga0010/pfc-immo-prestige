<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin — Immo Prestige</title>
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
            z-index: 100;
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
            text-align: left;
        }

        .menu-item:hover, .menu-item.active {
            background: rgba(201,168,76,0.15);
            color: #c9a84c;
            border-left: 3px solid #c9a84c;
        }

        .menu-item .icon { font-size: 18px; width: 24px; }

        .sidebar-footer {
            padding: 20px;
            border-top: 1px solid rgba(255,255,255,0.1);
        }

        .user-info { display: flex; align-items: center; gap: 10px; margin-bottom: 15px; }

        .user-avatar {
            width: 40px; height: 40px;
            background: #c9a84c;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: white; font-weight: 700; font-size: 16px;
        }

        .user-name { color: white; font-size: 14px; font-weight: 600; }
        .user-role { color: #888; font-size: 12px; }

        .btn-logout {
            display: block; width: 100%; padding: 10px;
            background: rgba(255,255,255,0.05);
            color: #aaa;
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 8px;
            text-align: center; text-decoration: none; font-size: 13px;
            transition: all 0.3s;
        }

        .btn-logout:hover { background: #c0392b; color: white; border-color: #c0392b; }

        .main { margin-left: 260px; flex: 1; min-height: 100vh; }

        .topbar {
            background: white; padding: 15px 30px;
            display: flex; justify-content: space-between; align-items: center;
            box-shadow: 0 1px 10px rgba(0,0,0,0.08);
            position: sticky; top: 0; z-index: 50;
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
            background: white; border-radius: 12px; padding: 24px;
            display: flex; align-items: center; gap: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            transition: transform 0.3s;
        }

        .stat-card:hover { transform: translateY(-3px); }

        .stat-icon {
            width: 56px; height: 56px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center; font-size: 24px;
        }

        .stat-icon.blue { background: #e8f4fd; }
        .stat-icon.gold { background: #fef9e7; }
        .stat-icon.green { background: #eafaf1; }
        .stat-icon.red { background: #fdecea; }

        .stat-info .number { font-size: 28px; font-weight: 700; color: #1a1a2e; }
        .stat-info .label { font-size: 13px; color: #888; margin-top: 3px; }

        .section-card {
            background: white; border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 25px; overflow: hidden;
        }

        .section-header {
            padding: 20px 25px; border-bottom: 1px solid #f0f0f0;
            display: flex; justify-content: space-between; align-items: center;
        }

        .section-header h2 { font-size: 16px; font-weight: 700; color: #1a1a2e; }

        .btn-add {
            background: #c9a84c; color: white;
            padding: 8px 18px; border-radius: 8px;
            text-decoration: none; font-size: 13px; font-weight: 600;
            border: none; cursor: pointer; transition: opacity 0.3s;
        }

        .btn-add:hover { opacity: 0.9; }

        table { width: 100%; border-collapse: collapse; }

        th {
            background: #f8f9fa; padding: 12px 20px; text-align: left;
            font-size: 12px; font-weight: 600; color: #888;
            text-transform: uppercase; letter-spacing: 0.5px;
        }

        td {
            padding: 14px 20px; border-bottom: 1px solid #f5f5f5;
            font-size: 14px; color: #333;
        }

        tr:last-child td { border-bottom: none; }
        tr:hover td { background: #fafafa; }

        .badge {
            padding: 4px 10px; border-radius: 20px;
            font-size: 11px; font-weight: 600;
        }

        .badge-admin { background: #fdecea; color: #c0392b; }
        .badge-agent { background: #e8f4fd; color: #2980b9; }
        .badge-client { background: #eafaf1; color: #27ae60; }
        .badge-reception { background: #fef9e7; color: #f39c12; }
        .badge-disponible { background: #eafaf1; color: #27ae60; }
        .badge-vendu { background: #fdecea; color: #c0392b; }
        .badge-attente { background: #fef9e7; color: #f39c12; }

        .btn-edit {
            background: #3498db; color: white;
            padding: 5px 12px; border-radius: 5px;
            font-size: 12px; text-decoration: none; margin-right: 5px;
        }

        .btn-delete {
            background: #e74c3c; color: white;
            padding: 5px 12px; border-radius: 5px;
            font-size: 12px; border: none; cursor: pointer;
        }

        .tabs {
            display: flex; gap: 5px; margin-bottom: 25px;
            background: white; padding: 8px; border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .tab-btn {
            padding: 10px 20px; border: none; border-radius: 8px;
            cursor: pointer; font-size: 14px; font-weight: 500;
            color: #888; background: none; transition: all 0.3s;
        }

        .tab-btn.active { background: #1a1a2e; color: white; }

        .tab-content { display: none; }
        .tab-content.active { display: block; }

        .empty { text-align: center; padding: 40px; color: #aaa; font-size: 14px; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-logo">
        <h2>Immo <span>Prestige</span></h2>
        <p>Panel d'administration</p>
    </div>

    <div class="sidebar-menu">
        <div class="menu-section">Principal</div>
        <button class="menu-item active" onclick="showTab('overview')">
            <span class="icon">📊</span> Vue d'ensemble
        </button>
        <div class="menu-section">Gestion</div>
        <button class="menu-item" onclick="showTab('biens')">
            <span class="icon">🏠</span> Biens
        </button>
        <button class="menu-item" onclick="showTab('annonces')">
            <span class="icon">📢</span> Annonces
        </button>
        <button class="menu-item" onclick="showTab('utilisateurs')">
            <span class="icon">👥</span> Utilisateurs
        </button>
        <button class="menu-item" onclick="showTab('rendezvous')">
            <span class="icon">📅</span> Rendez-vous
        </button>
        <div class="menu-section">Site</div>
        <a href="/" class="menu-item">
            <span class="icon">🌐</span> Voir le site
        </a>
    </div>

    <div class="sidebar-footer">
        <div class="user-info">
            <div class="user-avatar">A</div>
            <div>
                <div class="user-name">{{ session('user_nom') }}</div>
                <div class="user-role">Administrateur</div>
            </div>
        </div>
        <a href="/logout" class="btn-logout">🚪 Déconnexion</a>
    </div>
</div>

<div class="main">
    <div class="topbar">
        <div>
            <h1 id="page-title">Vue d'ensemble</h1>
            <p>Bienvenue sur votre tableau de bord</p>
        </div>
        <div style="color:#888; font-size:13px;">
            {{ now()->format('d/m/Y') }}
        </div>
    </div>

    <div class="content">

        <div class="tabs">
            <button class="tab-btn active" onclick="showTab('overview')">📊 Vue d'ensemble</button>
            <button class="tab-btn" onclick="showTab('biens')">🏠 Biens</button>
            <button class="tab-btn" onclick="showTab('annonces')">📢 Annonces</button>
            <button class="tab-btn" onclick="showTab('utilisateurs')">👥 Utilisateurs</button>
            <button class="tab-btn" onclick="showTab('rendezvous')">📅 Rendez-vous</button>
        </div>

        <!-- TAB: VUE D'ENSEMBLE -->
        <div id="tab-overview" class="tab-content active">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon blue">🏠</div>
                    <div class="stat-info">
                        <div class="number">{{ $totalBiens }}</div>
                        <div class="label">Biens immobiliers</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon gold">📢</div>
                    <div class="stat-info">
                        <div class="number">{{ $totalAnnonces }}</div>
                        <div class="label">Annonces actives</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon green">👥</div>
                    <div class="stat-info">
                        <div class="number">{{ $totalClients }}</div>
                        <div class="label">Clients</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon red">📅</div>
                    <div class="stat-info">
                        <div class="number">{{ $totalRdv }}</div>
                        <div class="label">Rendez-vous</div>
                    </div>
                </div>
            </div>

            <div class="section-card">
                <div class="section-header">
                    <h2>🏠 Derniers Biens ajoutés</h2>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Titre</th>
                            <th>Catégorie</th>
                            <th>Prix</th>
                            <th>Adresse</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($biens->take(5) as $bien)
                        <tr>
                            <td>{{ $bien->titre }}</td>
                            <td>{{ $bien->categorie }}</td>
                            <td>{{ number_format($bien->prix, 0, ',', ' ') }} MAD</td>
                            <td>{{ $bien->adresse }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="empty">Aucun bien</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- TAB: BIENS -->
        <div id="tab-biens" class="tab-content">
            <div class="section-card">
                <div class="section-header">
                    <h2>🏠 Gestion des Biens</h2>
                    <a href="/biens/create" class="btn-add">+ Ajouter un bien</a>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Photo</th>
                            <th>ID</th>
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
                                    <img src="/{{ $img->chemin }}"
                                         style="width:60px; height:50px; object-fit:cover; border-radius:6px; border:1px solid #eee;">
                                @else
                                    <div style="width:60px; height:50px; background:#f0f0f0; border-radius:6px;
                                                display:flex; align-items:center; justify-content:center; font-size:20px;">
                                        🏠
                                    </div>
                                @endif
                            </td>
                            <td>#{{ $bien->idBiens }}</td>
                            <td>{{ $bien->titre }}</td>
                            <td>{{ $bien->categorie }}</td>
                            <td>{{ number_format($bien->prix, 0, ',', ' ') }} MAD</td>
                            <td>{{ $bien->adresse }}</td>
                            <td>
                                <a href="/biens/{{ $bien->idBiens }}/edit" class="btn-edit">✏️ Edit</a>
                                <a href="/biens/{{ $bien->idBiens }}/images" class="btn-edit"
                                   style="background:#27ae60;">📸 Photos</a>
                                <form method="POST" action="/biens/{{ $bien->idBiens }}" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-delete"
                                        onclick="return confirm('Supprimer ce bien ? Cette action est irréversible.')">
                                        🗑️
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="7" class="empty">Aucun bien trouvé</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- TAB: ANNONCES -->
        <div id="tab-annonces" class="tab-content">
            <div class="section-card">
                <div class="section-header">
                    <h2>📢 Gestion des Annonces</h2>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Bien</th>
                            <th>Type</th>
                            <th>Date Publication</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($annonces as $annonce)
                        <tr>
                            <td>#{{ $annonce->idAnnonce }}</td>
                            <td>
                                @if($annonce->bien)
                                    🏠 {{ $annonce->bien->titre }}
                                @else
                                    #{{ $annonce->id_biens }}
                                @endif
                            </td>
                            <td>{{ ucfirst($annonce->type) }}</td>
                            <td>{{ \Carbon\Carbon::parse($annonce->datePublication)->format('d/m/Y') }}</td>
                            <td>
                                @if($annonce->statut == 'en_attente')
                                    <span class="badge badge-attente">⏳ En attente</span>
                                @elseif($annonce->statut == 'publiee')
                                    <span class="badge badge-disponible">✅ Publiée</span>
                                @elseif($annonce->statut == 'rejetee')
                                    <span class="badge badge-vendu">❌ Rejetée</span>
                                @endif
                            </td>
                            <td>
                                @if($annonce->statut == 'en_attente')
                                    <form method="POST" action="/admin/annonces/{{ $annonce->idAnnonce }}/publier" style="display:inline;">
                                        @csrf
                                        <button type="submit"
                                            style="background:#27ae60; color:white; padding:5px 12px; border-radius:5px; border:none; cursor:pointer; font-size:12px;"
                                            onclick="return confirm('Publier cette annonce ?')">
                                            ✅ Publier
                                        </button>
                                    </form>
                                    <form method="POST" action="/admin/annonces/{{ $annonce->idAnnonce }}/rejeter" style="display:inline;">
                                        @csrf
                                        <button type="submit"
                                            style="background:#e74c3c; color:white; padding:5px 12px; border-radius:5px; border:none; cursor:pointer; font-size:12px;"
                                            onclick="return confirm('Rejeter cette annonce ?')">
                                            ❌ Rejeter
                                        </button>
                                    </form>
                                @endif
                                <form method="POST" action="/admin/annonces/{{ $annonce->idAnnonce }}" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-delete"
                                        onclick="return confirm('Supprimer cette annonce définitivement ?')">
                                        🗑️
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="empty">Aucune annonce</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- TAB: UTILISATEURS -->
        <div id="tab-utilisateurs" class="tab-content">
            <div class="section-card">
                <div class="section-header">
                    <h2>👥 Gestion des Utilisateurs</h2>
                    <a href="/utilisateurs/create" class="btn-add">+ Ajouter un utilisateur</a>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nom</th>
                            <th>Email</th>
                            <th>Téléphone</th>
                            <th>Rôle</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($utilisateurs as $user)
                        <tr>
                            <td>#{{ $user->id }}</td>
                            <td>{{ $user->nom }} {{ $user->prenom }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->telephone }}</td>
                            <td>
                                <span class="badge badge-{{ $user->role }}">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>
                            <td>
                                <a href="/utilisateurs/{{ $user->id }}/edit" class="btn-edit">✏️ Edit</a>
                                <form method="POST" action="/utilisateurs/{{ $user->id }}" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-delete"
                                        onclick="return confirm('Supprimer cet utilisateur définitivement ?')">
                                        🗑️
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="empty">Aucun utilisateur</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- TAB: RENDEZ-VOUS -->
        <div id="tab-rendezvous" class="tab-content">
            <div class="section-card">
                <div class="section-header">
                    <h2>📅 Gestion des Rendez-vous</h2>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Client</th>
                            <th>Bien</th>
                            <th>Agent</th>
                            <th>Date</th>
                            <th>Heure</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rendezvous as $rdv)
                        <tr>
                            <td>#{{ $rdv->idRdv }}</td>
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
                            <td>
                                @if($rdv->agent)
                                    {{ $rdv->agent->nom }} {{ $rdv->agent->prenom }}
                                @else — @endif
                            </td>
                            <td>{{ \Carbon\Carbon::parse($rdv->dateRdv)->format('d/m/Y') }}</td>
                            <td>{{ substr($rdv->heur, 0, 5) }}</td>
                            <td>
                                @if($rdv->statut == 'confirme')
                                    <span class="badge badge-disponible">✅ Confirmé</span>
                                @elseif($rdv->statut == 'en_attente')
                                    <span class="badge badge-attente">⏳ En attente</span>
                                @elseif($rdv->statut == 'annule')
                                    <span class="badge badge-vendu">❌ Annulé</span>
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

    const tab = document.getElementById('tab-' + name);
    if (tab) tab.classList.add('active');

    const titles = {
        'overview': 'Vue d\'ensemble',
        'biens': 'Gestion des Biens',
        'annonces': 'Gestion des Annonces',
        'utilisateurs': 'Gestion des Utilisateurs',
        'rendezvous': 'Gestion des Rendez-vous'
    };
    document.getElementById('page-title').textContent = titles[name] || 'Dashboard';
}
</script>

</body>
</html>