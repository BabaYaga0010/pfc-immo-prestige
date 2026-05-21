@extends('layouts.app')

@section('title', 'Annonces — Immo Prestige')

@section('styles')
<style>
    .page-hero {
        background: linear-gradient(135deg, #1a1a2e, #0f3460);
        padding: 50px 40px;
        text-align: center;
        color: white;
    }

    .page-hero h1 { font-size: 36px; font-weight: 700; margin-bottom: 10px; }
    .page-hero h1 span { color: #c9a84c; }
    .page-hero p { color: #aaa; font-size: 16px; }

    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 40px 20px;
    }

    /* FILTRES */
    .filtres {
        background: white;
        border-radius: 12px;
        padding: 25px 30px;
        box-shadow: 0 2px 15px rgba(0,0,0,0.08);
        margin-bottom: 35px;
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
        align-items: flex-end;
    }

    .filtre-group {
        display: flex;
        flex-direction: column;
        gap: 6px;
        flex: 1;
        min-width: 150px;
    }

    .filtre-group label {
        font-size: 12px;
        font-weight: 600;
        color: #888;
        text-transform: uppercase;
    }

    .filtre-group select {
        padding: 10px 14px;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        font-size: 14px;
        outline: none;
        transition: border-color 0.3s;
    }

    .filtre-group select:focus { border-color: #c9a84c; }

    .btn-filtrer {
        padding: 10px 25px;
        background: #c9a84c;
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        align-self: flex-end;
    }

    .btn-reset {
        padding: 10px 20px;
        background: #f5f5f5;
        color: #555;
        border: none;
        border-radius: 8px;
        font-size: 14px;
        cursor: pointer;
        text-decoration: none;
        align-self: flex-end;
    }

    /* RESULTATS */
    .resultats-count {
        font-size: 15px;
        color: #555;
        margin-bottom: 25px;
    }

    .resultats-count strong { color: #1a1a2e; }

    /* GRID */
    .annonces-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 25px;
    }

    .annonce-card {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        transition: transform 0.3s, box-shadow 0.3s;
    }

    .annonce-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 35px rgba(0,0,0,0.15);
    }

    .annonce-img {
        width: 100%;
        height: 220px;
        object-fit: cover;
        display: block;
    }

    .annonce-img-placeholder {
        width: 100%;
        height: 220px;
        background: linear-gradient(135deg, #1a1a2e, #0f3460);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 60px;
    }

    .annonce-badge {
        position: relative;
    }

    .badge-type {
        position: absolute;
        top: -15px;
        left: 15px;
        background: #c9a84c;
        color: white;
        padding: 5px 15px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
    }

    .badge-dispo {
        position: absolute;
        top: -15px;
        right: 15px;
        padding: 5px 15px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
    }

    .badge-dispo.disponible { background: #eafaf1; color: #27ae60; }
    .badge-dispo.indisponible { background: #fdecea; color: #c0392b; }

    .annonce-body { padding: 25px 20px 20px; }

    .annonce-titre {
        font-size: 17px;
        font-weight: 700;
        color: #1a1a2e;
        margin-bottom: 8px;
    }

    .annonce-adresse {
        color: #888;
        font-size: 13px;
        margin-bottom: 8px;
    }

    .annonce-adresse::before { content: "📍 "; }

    .annonce-date {
        color: #aaa;
        font-size: 12px;
        margin-bottom: 15px;
    }

    .annonce-date::before { content: "📅 "; }

    .annonce-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-top: 1px solid #f0f0f0;
        padding-top: 15px;
    }

    .annonce-prix {
        font-size: 20px;
        font-weight: 700;
        color: #c9a84c;
    }

    .annonce-categorie {
        background: #f0f0f0;
        color: #555;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    .btn-voir {
        background: #1a1a2e;
        color: white;
        padding: 8px 18px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        transition: background 0.3s;
    }

    .btn-voir:hover { background: #0f3460; }

    .empty-state {
        text-align: center;
        padding: 80px 40px;
        color: #888;
    }

    .empty-state .icon { font-size: 60px; margin-bottom: 20px; }
    .empty-state h3 { font-size: 20px; color: #555; margin-bottom: 10px; }
</style>
@endsection

@section('content')

<!-- HERO -->
<div class="page-hero">
    <h1>Nos <span>Annonces</span></h1>
    <p>{{ $totalAnnonces }} annonces disponibles</p>
</div>

<div class="container">

    <!-- FILTRES -->
   <form method="GET" action="/annonces">
    <div class="filtres">
        <div class="filtre-group">
            <label>Type</label>
            <select name="type">
                <option value="">Tous</option>
                <option value="vente" {{ request('type') == 'vente' ? 'selected' : '' }}>Vente</option>
                <option value="location" {{ request('type') == 'location' ? 'selected' : '' }}>Location</option>
            </select>
        </div>

        <div class="filtre-group">
            <label>Disponibilité</label>
            <select name="disponible">
                <option value="">Tous</option>
                <option value="1" {{ request('disponible') === '1' ? 'selected' : '' }}>Disponible</option>
                <option value="0" {{ request('disponible') === '0' ? 'selected' : '' }}>Indisponible</option>
            </select>
        </div>

        <div class="filtre-group">
            <label>Catégorie</label>
            <select name="categorie">
                <option value="">Toutes</option>
                @foreach(['villa','appartement','terrain','bureau','commercial','riad'] as $cat)
                    <option value="{{ $cat }}" {{ request('categorie') == $cat ? 'selected' : '' }}>
                        {{ ucfirst($cat) }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="filtre-group">
            <label>Ville</label>
            <input type="text" name="ville" placeholder="Ex: Casablanca"
                   value="{{ request('ville') }}"
                   style="padding:10px 14px; border:2px solid #e0e0e0; border-radius:8px; font-size:14px; outline:none;">
        </div>

        <div class="filtre-group">
            <label>Prix min (MAD)</label>
            <input type="number" name="prix_min" placeholder="Ex: 2000"
                   value="{{ request('prix_min') }}"
                   style="padding:10px 14px; border:2px solid #e0e0e0; border-radius:8px; font-size:14px; outline:none;">
        </div>

        <div class="filtre-group">
            <label>Prix max (MAD)</label>
            <input type="number" name="prix_max" placeholder="Ex: 500000"
                   value="{{ request('prix_max') }}"
                   style="padding:10px 14px; border:2px solid #e0e0e0; border-radius:8px; font-size:14px; outline:none;">
        </div>

        <button type="submit" class="btn-filtrer">🔍 Filtrer</button>
        <a href="/annonces" class="btn-reset">✕ Reset</a>
    </div>
</form>

    <!-- RÉSULTATS -->
    <div class="resultats-count">
        <strong>{{ $annonces->count() }}</strong> annonce(s) trouvée(s)
    </div>

    <!-- LISTE -->
    @if($annonces->count() > 0)
        <div class="annonces-grid">
            @foreach($annonces as $annonce)
                @if($annonce->bien)
                <div class="annonce-card">
                    @php $img = \App\Models\Image::where('id_biens', $annonce->bien->idBiens)->first(); @endphp
                    @if($img)
                        <img src="/{{ $img->chemin }}" class="annonce-img" alt="{{ $annonce->bien->titre }}">
                    @else
                        <div class="annonce-img-placeholder">🏠</div>
                    @endif

                    <div class="annonce-badge">
                        <span class="badge-type">{{ $annonce->type ?? 'Vente' }}</span>
                        <span class="badge-dispo {{ $annonce->disponible ? 'disponible' : 'indisponible' }}">
                            {{ $annonce->disponible ? '✅ Disponible' : '❌ Indisponible' }}
                        </span>
                    </div>

                    <div class="annonce-body">
                        <div class="annonce-titre">{{ $annonce->bien->titre }}</div>
                        <div class="annonce-adresse">{{ $annonce->bien->adresse }}</div>
                        <div class="annonce-date">
                            Publié le {{ \Carbon\Carbon::parse($annonce->datePublication)->format('d/m/Y') }}
                        </div>

                        <div class="annonce-footer">
                            <div>
                                <div class="annonce-prix">
                                    {{ number_format($annonce->bien->prix, 0, ',', ' ') }} MAD
                                </div>
                                <span class="annonce-categorie">{{ ucfirst($annonce->bien->categorie) }}</span>
                            </div>
                            <a href="/biens/{{ $annonce->bien->idBiens }}" class="btn-voir">
                                Voir détail →
                            </a>
                        </div>
                    </div>
                </div>
                @endif
            @endforeach
        </div>
    @else
        <div class="empty-state">
            <div class="icon">📢</div>
            <h3>Aucune annonce trouvée</h3>
            <p>Essayez de modifier vos critères</p>
            <a href="/annonces" style="color:#c9a84c; margin-top:15px; display:inline-block;">
                → Voir toutes les annonces
            </a>
        </div>
    @endif

</div>

@endsection