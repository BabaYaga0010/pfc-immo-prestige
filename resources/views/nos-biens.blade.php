@extends('layouts.app')

@section('title', 'Nos Biens — Immo Prestige')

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

    .filtre-group select,
    .filtre-group input {
        padding: 10px 14px;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        font-size: 14px;
        outline: none;
        transition: border-color 0.3s;
    }

    .filtre-group select:focus,
    .filtre-group input:focus { border-color: #c9a84c; }

    .btn-filtrer {
        padding: 10px 25px;
        background: #c9a84c;
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: opacity 0.3s;
        align-self: flex-end;
    }

    .btn-filtrer:hover { opacity: 0.9; }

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
        display: inline-flex;
        align-items: center;
    }

    /* RÉSULTATS */
    .resultats-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }

    .resultats-count {
        font-size: 15px;
        color: #555;
    }

    .resultats-count strong { color: #1a1a2e; }

    /* GRID */
    .biens-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
        gap: 25px;
    }

    .bien-card {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        transition: transform 0.3s, box-shadow 0.3s;
    }

    .bien-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 35px rgba(0,0,0,0.15);
    }

    .bien-img {
        width: 100%;
        height: 220px;
        object-fit: cover;
        display: block;
    }

    .bien-img-placeholder {
        width: 100%;
        height: 220px;
        background: linear-gradient(135deg, #1a1a2e, #0f3460);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 60px;
    }

    .bien-body { padding: 20px; }

    .bien-categorie {
        background: #fef9e7;
        color: #c9a84c;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        display: inline-block;
        margin-bottom: 10px;
        text-transform: uppercase;
    }

    .bien-titre {
        font-size: 17px;
        font-weight: 700;
        color: #1a1a2e;
        margin-bottom: 8px;
    }

    .bien-adresse {
        color: #888;
        font-size: 13px;
        margin-bottom: 15px;
    }

    .bien-adresse::before { content: "📍 "; }

    .bien-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-top: 1px solid #f0f0f0;
        padding-top: 15px;
    }

    .bien-prix {
        font-size: 20px;
        font-weight: 700;
        color: #c9a84c;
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

    /* EMPTY */
    .empty-state {
        text-align: center;
        padding: 80px 40px;
        color: #888;
    }

    .empty-state .icon { font-size: 60px; margin-bottom: 20px; }
    .empty-state h3 { font-size: 20px; color: #555; margin-bottom: 10px; }

    /* PAGINATION */
    .pagination {
        display: flex;
        justify-content: center;
        gap: 8px;
        margin-top: 40px;
        flex-wrap: wrap;
    }

    .pagination a, .pagination span {
        padding: 8px 16px;
        border-radius: 8px;
        font-size: 14px;
        text-decoration: none;
        border: 2px solid #e0e0e0;
        color: #555;
        transition: all 0.3s;
    }

    .pagination a:hover { border-color: #c9a84c; color: #c9a84c; }
    .pagination .active { background: #c9a84c; border-color: #c9a84c; color: white; }
</style>
@endsection

@section('content')

<!-- HERO -->
<div class="page-hero">
    <h1>Nos <span>Biens Immobiliers</span></h1>
    <p>{{ $totalBiens }} biens disponibles à vendre et à louer au Maroc</p>
</div>

<div class="container">

    <!-- FILTRES -->
    <form method="GET" action="/nos-biens">
        <div class="filtres">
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
                <label>Prix minimum</label>
                <input type="number" name="prix_min"
                       value="{{ request('prix_min') }}"
                       placeholder="Ex: 500000">
            </div>

            <div class="filtre-group">
                <label>Prix maximum</label>
                <input type="number" name="prix_max"
                       value="{{ request('prix_max') }}"
                       placeholder="Ex: 5000000">
            </div>

            <div class="filtre-group">
                <label>Ville</label>
                <input type="text" name="ville"
                       value="{{ request('ville') }}"
                       placeholder="Ex: Rabat, Casablanca">
            </div>

            <button type="submit" class="btn-filtrer">🔍 Filtrer</button>
            <a href="/nos-biens" class="btn-reset">✕ Reset</a>
        </div>
    </form>

    <!-- RÉSULTATS -->
    <div class="resultats-header">
        <div class="resultats-count">
            <strong>{{ $biens->count() }}</strong> bien(s) trouvé(s)
            @if(request('categorie'))
                — Catégorie : <strong>{{ ucfirst(request('categorie')) }}</strong>
            @endif
            @if(request('ville'))
                — Ville : <strong>{{ request('ville') }}</strong>
            @endif
        </div>
    </div>

    <!-- LISTE DES BIENS -->
    @if($biens->count() > 0)
        <div class="biens-grid">
            @foreach($biens as $bien)
                <div class="bien-card">
                    @php $img = \App\Models\Image::where('id_biens', $bien->idBiens)->first(); @endphp
                    @if($img)
                        <img src="/{{ $img->chemin }}" class="bien-img" alt="{{ $bien->titre }}">
                    @else
                        <div class="bien-img-placeholder">🏠</div>
                    @endif

                    <div class="bien-body">
                        <span class="bien-categorie">{{ $bien->categorie }}</span>
                        <div class="bien-titre">{{ $bien->titre }}</div>
                        <div class="bien-adresse">{{ $bien->adresse }}</div>
                        <div class="bien-footer">
                            <div class="bien-prix">
                                {{ number_format($bien->prix, 0, ',', ' ') }} MAD
                            </div>
                            <a href="/biens/{{ $bien->idBiens }}" class="btn-voir">
                                Voir détail →
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="empty-state">
            <div class="icon">🔍</div>
            <h3>Aucun bien trouvé</h3>
            <p>Essayez de modifier vos critères de recherche</p>
            <a href="/nos-biens" style="color:#c9a84c; margin-top:15px; display:inline-block;">
                → Voir tous les biens
            </a>
        </div>
    @endif

</div>

@endsection