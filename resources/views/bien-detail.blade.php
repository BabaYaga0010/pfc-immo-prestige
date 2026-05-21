@extends('layouts.app')

@section('title', $bien->titre . ' — Immo Prestige')

@section('styles')
<style>
    .detail-container {
        max-width: 1200px;
        margin: 30px auto;
        padding: 0 20px;
    }

    /* BREADCRUMB */
    .breadcrumb {
        font-size: 13px;
        color: #888;
        margin-bottom: 20px;
    }
    .breadcrumb a { color: #c9a84c; text-decoration: none; }
    .breadcrumb span { margin: 0 8px; }

    /* TITRE */
    .bien-title {
        font-size: 28px;
        font-weight: 700;
        color: #1a1a2e;
        margin-bottom: 5px;
    }

    .bien-adresse-top {
        color: #888;
        font-size: 15px;
        margin-bottom: 25px;
    }

    .bien-adresse-top::before { content: "📍 "; }

    /* LAYOUT PRINCIPAL */
    .detail-grid {
        display: grid;
        grid-template-columns: 1fr 380px;
        gap: 30px;
        align-items: start;
    }

    /* GALERIE */
    .galerie {
        border-radius: 12px;
        overflow: hidden;
        margin-bottom: 15px;
        position: relative;
    }

    .main-photo {
        width: 100%;
        height: 450px;
        object-fit: cover;
        display: block;
        cursor: zoom-in;
    }

    .main-photo-placeholder {
        width: 100%;
        height: 450px;
        background: linear-gradient(135deg, #1a1a2e, #0f3460);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 80px;
    }

    /* Nav galerie */
    .galerie-nav {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        background: rgba(0,0,0,0.5);
        color: white;
        border: none;
        width: 44px;
        height: 44px;
        border-radius: 50%;
        font-size: 18px;
        cursor: pointer;
        transition: background 0.3s;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .galerie-nav:hover { background: rgba(0,0,0,0.8); }
    .galerie-nav.prev { left: 15px; }
    .galerie-nav.next { right: 15px; }

    /* Thumbnails */
    .thumbnails {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 25px;
    }

    .thumbnail {
        width: 80px;
        height: 60px;
        object-fit: cover;
        border-radius: 6px;
        cursor: pointer;
        border: 2px solid transparent;
        transition: border-color 0.3s;
    }

    .thumbnail:hover,
    .thumbnail.active { border-color: #c9a84c; }

    /* INFOS RAPIDES */
    .infos-rapides {
        display: flex;
        gap: 20px;
        padding: 15px 0;
        border-top: 1px solid #f0f0f0;
        border-bottom: 1px solid #f0f0f0;
        margin-bottom: 25px;
        flex-wrap: wrap;
    }

    .info-item {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 14px;
        color: #555;
    }

    .info-item .info-icon { font-size: 18px; }

    /* DESCRIPTION */
    .section-title {
        font-size: 20px;
        font-weight: 700;
        color: #1a1a2e;
        margin-bottom: 15px;
        padding-bottom: 10px;
        border-bottom: 2px solid #c9a84c;
        display: inline-block;
    }

    .description-text {
        color: #555;
        line-height: 1.8;
        font-size: 15px;
        margin-bottom: 30px;
    }

    /* CARACTERISTIQUES */
    .caract-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
        margin-bottom: 30px;
    }

    .caract-item {
        display: flex;
        justify-content: space-between;
        padding: 12px 15px;
        background: #f8f9fa;
        border-radius: 8px;
        font-size: 14px;
    }

    .caract-item .caract-label { color: #888; }
    .caract-item .caract-value { font-weight: 600; color: #1a1a2e; }

    /* SIDEBAR DROITE */
    .sidebar-right {
        position: sticky;
        top: 90px;
    }

    /* PRIX CARD */
    .prix-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        padding: 25px;
        margin-bottom: 20px;
        border-top: 4px solid #c9a84c;
    }

    .prix-principal {
        font-size: 32px;
        font-weight: 700;
        color: #c9a84c;
        margin-bottom: 5px;
    }

    .prix-type {
        font-size: 14px;
        color: #888;
        margin-bottom: 20px;
    }

    .badge-categorie {
        background: #1a1a2e;
        color: white;
        padding: 6px 16px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
        display: inline-block;
        margin-bottom: 20px;
    }

    .ref {
        font-size: 12px;
        color: #aaa;
        margin-bottom: 20px;
    }

    /* CONTACT CARD */
    .contact-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        overflow: hidden;
    }

    .contact-header {
        background: linear-gradient(135deg, #1a1a2e, #0f3460);
        color: white;
        padding: 20px;
        text-align: center;
    }

    .contact-header h3 {
        font-size: 18px;
        margin-bottom: 5px;
    }

    .contact-header p {
        font-size: 13px;
        color: #aaa;
    }

    .contact-body { padding: 20px; }

    .form-group {
        margin-bottom: 15px;
    }

    .form-group input,
    .form-group textarea,
    .form-group select {
        width: 100%;
        padding: 11px 15px;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        font-size: 14px;
        font-family: 'Segoe UI', sans-serif;
        outline: none;
        transition: border-color 0.3s;
    }

    .form-group input:focus,
    .form-group textarea:focus,
    .form-group select:focus {
        border-color: #c9a84c;
    }

    .form-group textarea {
        resize: vertical;
        min-height: 80px;
    }

    .btn-rdv {
        width: 100%;
        padding: 14px;
        background: #c9a84c;
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: opacity 0.3s;
    }

    .btn-rdv:hover { opacity: 0.9; }

    .alert-success {
        background: #eafaf1;
        color: #27ae60;
        padding: 12px;
        border-radius: 8px;
        margin-bottom: 15px;
        font-size: 14px;
        text-align: center;
    }

    /* AGENT INFO */
    .agent-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        padding: 20px;
        margin-bottom: 20px;
        text-align: center;
    }

    .agent-avatar {
        width: 60px;
        height: 60px;
        background: #c9a84c;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        color: white;
        font-weight: 700;
        margin: 0 auto 10px;
    }

    .agent-name {
        font-weight: 700;
        color: #1a1a2e;
        font-size: 16px;
    }

    .agent-role {
        color: #888;
        font-size: 13px;
        margin-bottom: 10px;
    }

    .agent-tel {
        color: #c9a84c;
        font-size: 14px;
        font-weight: 600;
    }

    /* BIENS SIMILAIRES */
    .similaires-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-top: 20px;
    }

    .similaire-card {
        background: white;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        transition: transform 0.3s;
        text-decoration: none;
        color: inherit;
        display: block;
    }

    .similaire-card:hover { transform: translateY(-3px); }

    .similaire-img {
        width: 100%;
        height: 150px;
        object-fit: cover;
        background: linear-gradient(135deg, #1a1a2e, #0f3460);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 40px;
    }

    .similaire-body { padding: 12px; }

    .similaire-titre {
        font-weight: 600;
        font-size: 14px;
        color: #1a1a2e;
        margin-bottom: 5px;
    }

    .similaire-prix {
        color: #c9a84c;
        font-weight: 700;
        font-size: 15px;
    }
</style>
@endsection

@section('content')
<div class="detail-container">

    <!-- BREADCRUMB -->
    <div class="breadcrumb">
        <a href="/">Accueil</a>
        <span>›</span>
        <a href="/">Propriétés</a>
        <span>›</span>
        {{ $bien->titre }}
    </div>

    <!-- TITRE -->
    <h1 class="bien-title">{{ $bien->titre }}</h1>
    <div class="bien-adresse-top">{{ $bien->adresse }}</div>

    <!-- GRID PRINCIPAL -->
    <div class="detail-grid">

        <!-- COLONNE GAUCHE -->
        <div>
            <!-- GALERIE -->
            <div class="galerie" id="galerie">
                @if($images->count() > 0)
                    <img src="/{{ $images[0]->chemin }}"
                         alt="{{ $bien->titre }}"
                         class="main-photo"
                         id="mainPhoto">
                    @if($images->count() > 1)
                        <button class="galerie-nav prev" onclick="changePhoto(-1)">‹</button>
                        <button class="galerie-nav next" onclick="changePhoto(1)">›</button>
                    @endif
                @else
                    <div class="main-photo-placeholder">🏠</div>
                @endif
            </div>

            <!-- THUMBNAILS -->
            @if($images->count() > 1)
            <div class="thumbnails">
                @foreach($images as $i => $img)
                    <img src="/{{ $img->chemin }}"
                         class="thumbnail {{ $i == 0 ? 'active' : '' }}"
                         onclick="setPhoto({{ $i }})"
                         alt="Photo {{ $i+1 }}">
                @endforeach
            </div>
            @endif

            <!-- INFOS RAPIDES -->
            <div class="infos-rapides">
                <div class="info-item">
                    <span class="info-icon">🏷️</span>
                    <span>{{ ucfirst($bien->categorie) }}</span>
                </div>
                <div class="info-item">
                    <span class="info-icon">📍</span>
                    <span>{{ $bien->adresse }}</span>
                </div>
                <div class="info-item">
                    <span class="info-icon">💰</span>
                    <span>{{ number_format($bien->prix, 0, ',', ' ') }} MAD</span>
                </div>
                @if($bien->agent)
                <div class="info-item">
                    <span class="info-icon">👤</span>
                    <span>Agent: {{ $bien->agent->nom }}</span>
                </div>
                @endif
            </div>

            <!-- DESCRIPTION -->
            <div class="section-title">Description</div>
            <div class="description-text">
                {{ $bien->description ?? 'Aucune description disponible pour ce bien.' }}
            </div>

            <!-- CARACTERISTIQUES -->
            <div class="section-title">Caractéristiques</div>
            <div class="caract-grid">
                <div class="caract-item">
                    <span class="caract-label">Catégorie</span>
                    <span class="caract-value">{{ ucfirst($bien->categorie) }}</span>
                </div>
                <div class="caract-item">
                    <span class="caract-label">Prix</span>
                    <span class="caract-value">{{ number_format($bien->prix, 0, ',', ' ') }} MAD</span>
                </div>
                <div class="caract-item">
                    <span class="caract-label">Adresse</span>
                    <span class="caract-value">{{ $bien->adresse }}</span>
                </div>
                <div class="caract-item">
                    <span class="caract-label">Référence</span>
                    <span class="caract-value">#{{ $bien->idBiens }}</span>
                </div>
            </div>

            <!-- BIENS SIMILAIRES -->
            @if($similaires->count() > 0)
            <div style="margin-top: 40px;">
                <div class="section-title">Biens Similaires</div>
                <div class="similaires-grid">
                    @foreach($similaires as $s)
                    <a href="/biens/{{ $s->idBiens }}" class="similaire-card">
                        @php $sImg = \App\Models\Image::where('id_biens', $s->idBiens)->first(); @endphp
                        @if($sImg)
                            <img src="/{{ $sImg->chemin }}" class="similaire-img" alt="{{ $s->titre }}">
                        @else
                            <div class="similaire-img">🏠</div>
                        @endif
                        <div class="similaire-body">
                            <div class="similaire-titre">{{ $s->titre }}</div>
                            <div class="similaire-prix">{{ number_format($s->prix, 0, ',', ' ') }} MAD</div>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        <!-- COLONNE DROITE (SIDEBAR) -->
        <div class="sidebar-right">

            <!-- PRIX -->
            <div class="prix-card">
                <div class="prix-principal">
                    {{ number_format($bien->prix, 0, ',', ' ') }} MAD
                </div>
                <div class="prix-type">Prix de vente</div>
                <span class="badge-categorie">{{ ucfirst($bien->categorie) }}</span>
                <div class="ref">Réf: #{{ $bien->idBiens }}</div>
            </div>

            <!-- AGENT -->
            @if($bien->agent)
            <div class="agent-card">
                <div class="agent-avatar">
                    {{ strtoupper(substr($bien->agent->nom, 0, 1)) }}
                </div>
                <div class="agent-name">{{ $bien->agent->nom }} {{ $bien->agent->prenom }}</div>
                <div class="agent-role">Agent Immobilier</div>
                @if($bien->agent->telephone)
                    <div class="agent-tel">📞 {{ $bien->agent->telephone }}</div>
                @endif
            </div>
            @endif

            <!-- FORMULAIRE RDV -->
            <div class="contact-card">
                <div class="contact-header">
                    <h3>📅 Demander un RDV</h3>
                    <p>{{ $bien->titre }}</p>
                </div>
                <div class="contact-body">

                    @if(session('rdv_success'))
                        <div class="alert-success">
                            ✅ Votre demande a été envoyée !
                        </div>
                    @endif

                @if(session('user_id'))
                    @if($bien->id_agent)
                        <form method="POST" action="/rendezvous">
                            @csrf
                            <input type="hidden" name="statut" value="en_attente">
                            <input type="hidden" name="id_client" value="{{ session('user_id') }}">
                            <input type="hidden" name="id_agent" value="{{ $bien->id_agent }}">
                            <input type="hidden" name="id_biens" value="{{ $bien->idBiens }}">

                            <div class="form-group">
                            <input type="date" name="dateRdv"
                            min="{{ date('Y-m-d') }}" required>
                            </div>
                            <div class="form-group">
                            <select name="heur" required>
                            <option value="">-- Choisir l'heure --</option>
                            <option>09:00:00</option>
                            <option>10:00:00</option>
                            <option>11:00:00</option>
                            <option>14:00:00</option>
                            <option>15:00:00</option>
                            <option>16:00:00</option>
                            <option>17:00:00</option>
                        </select>
                    </div>
                    <button type="submit" class="btn-rdv">
                        📅 Confirmer le RDV
                    </button>
                </form>
            @else
                <div style="text-align:center; padding: 20px; color: #888;">
                    ⚠️ Aucun agent assigné à ce bien.<br>
                    <small>Contactez-nous directement pour plus d'informations.</small>
                </div>
            @endif
@else
    <p style="color:#888; font-size:14px; text-align:center; margin-bottom:15px;">
        Connectez-vous pour demander un rendez-vous
    </p>
    <a href="/login" class="btn-rdv"
       style="display:block; text-align:center; text-decoration:none;">
        🔐 Se connecter
    </a>
@endif
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
const photos = @json($images->pluck('chemin'));
let currentIndex = 0;

function setPhoto(index) {
    currentIndex = index;
    const main = document.getElementById('mainPhoto');
    if (main) {
        main.src = '/' + photos[index];
    }
    document.querySelectorAll('.thumbnail').forEach((t, i) => {
        t.classList.toggle('active', i === index);
    });
}

function changePhoto(dir) {
    currentIndex = (currentIndex + dir + photos.length) % photos.length;
    setPhoto(currentIndex);
}
</script>
@endsection