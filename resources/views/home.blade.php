@extends('layouts.app')

@section('title', 'Immo Prestige — Accueil')

@section('styles')
<style>
/* ===== MARQUEE  ===== */
    .marquee-bar {
        background: #1a1a2e;
        overflow: hidden;
        padding: 10px 0;
        border-bottom: 2px solid #1a1a2e;
    }

    .marquee-text {
        display: inline-block;
        white-space: nowrap;
        color: #f5f4f1ff;
        font-weight: 700;
        font-size: 16px;
         animation: move 80s linear infinite;
    }

    @keyframes move {
        0% { transform: translateX(100%); }
        100% { transform: translateX(-100%); }
    }
    .name {
    font-weight: 700;
    transition: 0.3s;
}


.n1 { color: #c19090ff; }
.n2 { color: #108bf0ff; }
.n3 { color: #638068ff; }
.n4 { color: #4f7405ff; }
.n5 { color: #d31db2ff; }
.n6 { color: #fefcfcff; }

.dot {
    color: #999;
    margin: 0 8px;
}

.space {
    margin: 0 10px;
    color: #ccc;
}

.label {
    color: #c9a84c;   
    font-weight: 800;
}
.space{
    color: #c9a84c;   
    font-weight: 800;
}

.marquee-logo {
    height: 28px;
    width: auto;
    vertical-align: middle;
    margin: 0 12px;
}



    /* ===== HERO ===== */
    .hero {
        background: linear-gradient(135deg, rgba(26,26,46,0.85), rgba(15,52,96,0.85)),
                    url('https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=1600') center/cover;
        min-height: 600px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 60px 20px;
        color: white;
    }

    .hero h1 {
        font-size: 52px;
        font-weight: 700;
        margin-bottom: 20px;
        line-height: 1.2;
    }

    .hero h1 span { color: #c9a84c; }

    .hero p {
        font-size: 20px;
        color: #ccc;
        margin-bottom: 40px;
        max-width: 600px;
    }

    /* ===== SEARCH BAR ===== */
    .search-bar {
        background: white;
        border-radius: 12px;
        padding: 20px 30px;
        display: flex;
        gap: 15px;
        align-items: center;
        box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        flex-wrap: wrap;
        justify-content: center;
        max-width: 800px;
        width: 100%;
    }

    .search-bar select,
    .search-bar input {
        padding: 12px 16px;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        font-size: 14px;
        outline: none;
        transition: border-color 0.3s;
        min-width: 160px;
    }

    .search-bar select:focus,
    .search-bar input:focus {
        border-color: #c9a84c;
    }

    .search-bar button {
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

    .search-bar button:hover { opacity: 0.9; }

    /* ===== STATS ===== */
    .stats {
        display: flex;
        justify-content: center;
        gap: 40px;
        padding: 40px;
        background: white;
        flex-wrap: wrap;
    }

    .stat-item {
        text-align: center;
    }

    .stat-item .number {
        font-size: 36px;
        font-weight: 700;
        color: #c9a84c;
    }

    .stat-item .label {
        font-size: 14px;
        color: #888;
        margin-top: 4px;
    }

    /* ===== SECTION BIENS ===== */
    .section {
        padding: 60px 40px;
        max-width: 1200px;
        margin: 0 auto;
    }

    .section-title {
        text-align: center;
        margin-bottom: 40px;
    }

    .section-title h2 {
        font-size: 32px;
        color: #1a1a2e;
        font-weight: 700;
    }

    .section-title p {
        color: #888;
        margin-top: 10px;
        font-size: 16px;
    }

    .section-title span { color: #c9a84c; }

    /* ===== CARDS BIENS ===== */
    .biens-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
        gap: 30px;
    }

    .bien-card {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        transition: transform 0.3s, box-shadow 0.3s;
        cursor: pointer;
    }

    .bien-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 40px rgba(0,0,0,0.15);
    }

    .bien-img {
        width: 100%;
        height: 220px;
        object-fit: cover;
        background: linear-gradient(135deg, #1a1a2e, #0f3460);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #c9a84c;
        font-size: 50px;
    }

    .bien-body {
        padding: 20px;
    }

    .bien-categorie {
        background: #fff3cd;
        color: #c9a84c;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        display: inline-block;
        margin-bottom: 10px;
        text-transform: uppercase;
    }

    .bien-titre {
        font-size: 18px;
        font-weight: 700;
        color: #1a1a2e;
        margin-bottom: 8px;
    }

    .bien-adresse {
        color: #888;
        font-size: 14px;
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

    /* ===== CTA ===== */
    .cta {
        background: linear-gradient(135deg, #1a1a2e, #0f3460);
        color: white;
        text-align: center;
        padding: 60px 40px;
        margin-top: 40px;
    }

    .cta h2 {
        font-size: 32px;
        margin-bottom: 15px;
    }

    .cta p {
        color: #ccc;
        margin-bottom: 30px;
        font-size: 16px;
    }

    .cta a {
        background: #c9a84c;
        color: white;
        padding: 14px 40px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 16px;
        font-weight: 600;
        transition: opacity 0.3s;
    }

    .cta a:hover { opacity: 0.9; }

    .empty-state {
        text-align: center;
        padding: 60px;
        color: #888;
    }

    .empty-state .icon { font-size: 60px; margin-bottom: 20px; }
</style>
@endsection

@section('content')

@section('content')

<div class="marquee-bar">
    <div class="marquee-text">
<!-- LOGO FIRST -->
        <img src="{{ asset('images/logo.png') }}" class="marquee-logo">
        <span class="label">Réalisé par:</span>

        <span class="name n1">Mohamed SAMLALI</span>
        <span class="dot">|</span>

        <span class="name n2">Yahya DINI</span>
        <span class="dot">|</span>

        <span class="name n3">Anas BELMOKHTAREN</span>
        <span class="dot">|</span>

        <span class="name n4">Ahmed FEIZI</span>
        <span class="dot">|</span>

        <span class="name n5">Sara EL KHADERI</span>

        <span class="space"> — Encadré par : </span>

        <span class="name n6">Mme ELGUEDDARI Kaouthar</span>
        <!-- LOGO FIRST -->
        <img src="{{ asset('images/logo.png') }}" class="marquee-logo">

    </div>
</div>


    <!-- HERO -->
    <div class="hero">
        <h1>Votre futur commence<br>avec <span>Immo Prestige</span></h1>
        <p> Explorez des propriétés haut de gamme conçues pour un style 
    de vie élégant et confortable.</p>

        <div class="search-bar">
            <select name="type">
                <option value="">Type de transaction</option>
                <option>Vente</option>
                <option>Location</option>
            </select>
            <select name="categorie">
                <option value="">Catégorie</option>
                <option>Villa</option>
                <option>Appartement</option>
                <option>Terrain</option>
                <option>Commercial</option>
            </select>
            <input type="text" placeholder="Ville ou quartier...">
            <button>🔍 Rechercher</button>
        </div>
    </div>

    <!-- STATS -->
    <div class="stats">
        <div class="stat-item">
            <div class="number">{{ $totalBiens }}</div>
            <div class="label">Biens disponibles</div>
        </div>
        <div class="stat-item">
            <div class="number">{{ $totalAnnonces }}</div>
            <div class="label">Annonces actives</div>
        </div>
        <div class="stat-item">
            <div class="number">{{ $totalClients }}</div>
            <div class="label">Clients satisfaits</div>
        </div>
        <div class="stat-item">
            <div class="number">10+</div>
            <div class="label">Années d'expérience</div>
        </div>
    </div>

    <!-- BIENS -->
    <div class="section">
        <div class="section-title">
            <h2>Nos <span>Derniers Biens</span></h2>
            <p>Découvrez notre sélection de biens immobiliers de prestige</p>
        </div>

        @if($biens->count() > 0)
            <div class="biens-grid">
                @foreach($biens as $bien)
                    <div class="bien-card">
                        <div class="bien-img">
                            @php
                                $img = \App\Models\Image::where('id_biens', $bien->idBiens)->first();
                            @endphp
                            @if($img)
                                <img src="/{{ $img->chemin }}"
                                    style="width:100%; height:100%; object-fit:cover;">
                            @else
                                🏠
                            @endif
                        </div>
                        <div class="bien-body">
                            <span class="bien-categorie">{{ $bien->categorie }}</span>
                            <div class="bien-titre">{{ $bien->titre }}</div>
                            <div class="bien-adresse">{{ $bien->adresse }}</div>
                            <div class="bien-footer">
                                <div class="bien-prix">
                                    {{ number_format($bien->prix, 0, ',', ' ') }} MAD
                                </div>
                                <a href="/biens/{{ $bien->idBiens }}" class="btn-voir">
                                    Voir détail
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty-state">
                <div class="icon">🏠</div>
                <p>Aucun bien disponible pour le moment</p>
            </div>
        @endif
    </div>

    <!-- CTA -->
    <div class="cta">
        <h2> Vous souhaitez acheter, vendre ou louer un bien immobilier ?</h2>
        <p>
            <span style="color:#ffffff; font-weight:700;">
            IMMO
    <span style="color:#c9a84c; font-weight:700;">
         PRSTIGE
  <span style="font-style: italic; font-weight: normal; color: #ffffff;">
    vous accompagne à chaque étape avec des offres exclusives,
    un service professionnel et une expérience immobilière haut de gamme.
</span>
</p>
        <a href="/login">Contactez-nous</a>
    </div>

@endsection