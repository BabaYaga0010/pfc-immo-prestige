<!DOCTYPE html>
<html lang="fr">
<head>
    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Immo Prestige')</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f5f5f5;
            color: #333;
        }

        /* ===== NAVBAR ===== */
        nav {
            background: #1a1a2e;
            padding: 0 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 70px;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 20px rgba(0,0,0,0.3);
        }

        .nav-logo {
    display: flex;
    align-items: center;
    gap: 10px;
    text-decoration: none;
}

.nav-logo img {
    height: 45px;
    width: auto;
}


.brand-name {
    display: flex;
    gap: 5px;
    align-items: center;
}

.imm {
    color: #ffffff;
    font-weight: 700;
}

.prestige {
    color: #c9a84c;
    font-weight: 700;
}

.project-img img{
    height:60px;
    width:auto;
    border-radius:8px;
    object-fit:cover;
    margin:0 15px;
    box-shadow:0 3px 10px rgba(0,0,0,0.2);
    transition:0.3s;
}

.project-img img:hover{
    transform:scale(1.1);
}



        .nav-links {
            display: flex;
            align-items: center;
            gap: 30px;
            list-style: none;
        }

        .nav-links a {
            color: #ccc;
            text-decoration: none;
            font-size: 15px;
            transition: color 0.3s;
        }

        .nav-links a:hover { color: #c9a84c; }

        .nav-btn {
            background: #c9a84c;
            color: white !important;
            padding: 8px 20px;
            border-radius: 6px;
            font-weight: 600 !important;
        }

        .nav-btn:hover { opacity: 0.9; }

        /* ===== FOOTER ===== */
      .footer{
    background:#1a1a2e;
    color:#aaa;
    text-align:center;
    padding:30px 20px;
    margin-top:60px;
    font-size:14px;
}

.footer-copy{
    font-size:14px;
    margin-bottom:8px;
}

.brand{
    color:#c9a84c;
    font-weight:700;
}

.footer-contact{
    color:#bbb;
    font-size:13px;
}

.footer-contact:hover{
    color:#fff;
    transition:0.3s;
}

        /* ===== CONTENT ===== */
        .main-content {
            min-height: calc(100vh - 70px - 90px);
        }
    </style>
    @yield('styles')
</head>
<body>

    <!-- NAVBAR -->
    <nav>
      <a href="/" class="nav-logo">
    <img src="{{ asset('images/logo_site.png') }}" alt="Immo Prestige">

    <span class="brand-name">
        <span class="imm">IMMO</span>
        <span class="prestige">PRESTIGE</span>
    </span>
</a>
<!-- IMAGE BETWEEN -->
<div class="project-img">
    <img src="{{ asset('images/project.png') }}">
</div>
        <ul class="nav-links">
   <li>
    <a href="/chatbot" class="nav-btn">💬 Chatbot</a>
</li>
    <li><a href="/">Accueil</a></li>
    <li><a href="/annonces">Annonces</a></li>
    @if(session('user_role') == 'admin' || session('user_role') == 'agent')
        <li><a href="/nos-biens">Nos Biens</a></li>
    @endif
    @if(session('user_id'))
        @if(session('user_role') == 'admin')
            <li><a href="/admin/dashboard">Dashboard</a></li>
        @elseif(session('user_role') == 'agent')
            <li><a href="/agent/dashboard">Dashboard</a></li>
        @elseif(session('user_role') == 'client')
            <li><a href="/client/dashboard">Mon espace</a></li>
        @elseif(session('user_role') == 'reception')
            <li><a href="/reception/dashboard">Dashboard</a></li>
        @endif
        <li><a href="/logout" class="nav-btn">Déconnexion</a></li>
    @else
        <li><a href="/login" class="nav-btn">Connexion</a></li>
    @endif
    </ul>
    </nav>

    <!-- CONTENU -->
    <div class="main-content">
        @yield('content')
    </div>

    <!-- FOOTER -->
    <footer class="footer">

    <p class="footer-copy">
        © 2026 <span class="brand">Immo Prestige</span> — Tous droits réservés
    </p>

    <p class="footer-contact">
        📍 Rabat, Maroc | 📧 contact@immoprestige.ma | 📞 +212 6 00 00 00 00
    </p>

</footer>

    @yield('scripts')
</body>
</html>