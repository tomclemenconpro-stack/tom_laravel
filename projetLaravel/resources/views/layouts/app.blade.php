<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ isset($title) ? $title . ' - ' : '' }}BiblioTech</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --bs-primary: #28624f;
            --bs-primary-rgb: 40, 98, 79;
            --bs-body-color: #263a33;
            --bs-body-bg: #f5f4ef;
            --bs-link-color: #28624f;
            --bs-link-hover-color: #173f35;
            --ink: #20372f;
            --forest: #173f35;
            --forest-light: #28624f;
            --paper: #f5f4ef;
            --sage: #e8eee8;
            --gold: #d7a45b;
            --muted: #74817b;
        }

        html { scroll-behavior: smooth; }

        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            color: var(--bs-body-color);
            background: var(--paper);
            font-family: "DM Sans", system-ui, -apple-system, "Segoe UI", sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        h1, h2, h3, h4, h5, h6 {
            color: var(--ink);
            font-family: "Playfair Display", Georgia, serif;
            letter-spacing: -.025em;
        }

        a { text-underline-offset: .18em; }

        .site-navbar {
            padding: .8rem 0;
            background: var(--forest) !important;
            box-shadow: 0 8px 24px rgba(17, 47, 39, .14);
        }

        .navbar-brand {
            display: inline-flex;
            align-items: center;
            color: #fff;
            font-family: "Playfair Display", Georgia, serif;
            font-size: 1.45rem;
            font-weight: 700;
            letter-spacing: -.03em;
        }

        .navbar-brand i { color: var(--gold); }

        .navbar-nav {
            gap: .12rem;
        }

        .navbar-nav .nav-link {
            margin: 0;
            padding: .55rem .82rem;
            border-radius: 999px;
            color: rgba(255, 255, 255, .76);
            font-size: .92rem;
            font-weight: 600;
            transition: color .2s ease, background-color .2s ease;
        }

        .navbar-nav .nav-link i {
            margin-right: .25rem;
        }

        .navbar-nav .nav-link:hover,
        .navbar-nav .nav-link.active {
            color: #fff;
            background: rgba(255, 255, 255, .12);
        }

        .navbar-toggler { border-color: rgba(255, 255, 255, .35); }
        .navbar-user { color: rgba(255, 255, 255, .82); font-size: .9rem; }

        .nav-search .form-control {
            min-width: 190px;
            border: 1px solid rgba(255, 255, 255, .2);
            background: rgba(255, 255, 255, .1);
            color: #fff;
        }

        .nav-search .form-control::placeholder { color: rgba(255, 255, 255, .68); }
        .nav-search .form-control:focus { background: rgba(255, 255, 255, .16); }

        .site-breadcrumb {
            border-bottom: 1px solid rgba(32, 55, 47, .07);
            background: rgba(255, 255, 255, .72) !important;
            box-shadow: none !important;
        }

        .breadcrumb { font-size: .9rem; }
        .breadcrumb-item a { color: var(--forest-light); text-decoration: none; }
        .breadcrumb-item.active { color: var(--muted); }

        main { flex: 1; padding-top: 2rem !important; padding-bottom: 3rem !important; }

        .card {
            overflow: hidden;
            border: 1px solid rgba(32, 55, 47, .08);
            border-radius: 1rem;
            background: #fff;
            box-shadow: 0 8px 24px rgba(38, 58, 51, .055);
            transition: transform .22s ease, box-shadow .22s ease;
        }

        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 34px rgba(38, 58, 51, .12);
        }

        .card-header {
            border-bottom-color: rgba(32, 55, 47, .08);
            background: #fff;
        }

        .btn {
            border-radius: .72rem;
            font-weight: 600;
            transition: transform .18s ease, box-shadow .18s ease, background-color .18s ease;
        }

        .btn:hover { transform: translateY(-1px); }

        .btn-primary {
            --bs-btn-bg: var(--forest-light);
            --bs-btn-border-color: var(--forest-light);
            --bs-btn-hover-bg: var(--forest);
            --bs-btn-hover-border-color: var(--forest);
            --bs-btn-active-bg: var(--forest);
            --bs-btn-active-border-color: var(--forest);
            box-shadow: 0 5px 12px rgba(40, 98, 79, .16);
        }

        .btn-outline-primary {
            --bs-btn-color: var(--forest-light);
            --bs-btn-border-color: rgba(40, 98, 79, .42);
            --bs-btn-hover-bg: var(--forest-light);
            --bs-btn-hover-border-color: var(--forest-light);
        }

        .form-control, .form-select {
            min-height: 2.8rem;
            border-color: #dce3dd;
            border-radius: .7rem;
        }

        .form-control:focus, .form-select:focus {
            border-color: #82a895;
            box-shadow: 0 0 0 .22rem rgba(40, 98, 79, .13);
        }

        .list-group-item {
            border-color: rgba(32, 55, 47, .09);
            padding: 1rem 1.15rem;
        }

        .list-group-item-action:hover { background: var(--sage); }

        .alert { border: 0; border-radius: .85rem; }

        .site-footer {
            margin-top: auto;
            background: var(--forest);
            color: rgba(255, 255, 255, .82);
        }

        .site-footer .footer-mark { color: var(--gold); }
        .site-footer small { color: rgba(255, 255, 255, .58); }

        .hero-panel {
            position: relative;
            overflow: hidden;
            isolation: isolate;
            padding: clamp(2.2rem, 6vw, 5rem);
            border-radius: 1.5rem;
            background:
                radial-gradient(ellipse at 82% 18%, rgba(215, 164, 91, .2), transparent 34%),
                linear-gradient(125deg, #173f35 0%, #28624f 100%);
            color: #fff;
            box-shadow: 0 22px 55px rgba(23, 63, 53, .2);
        }

        .hero-panel::after {
            position: absolute;
            z-index: -1;
            right: -9rem;
            bottom: -16rem;
            width: 31rem;
            height: 31rem;
            border: 1px solid rgba(255, 255, 255, .14);
            border-radius: 50%;
            box-shadow: 0 0 0 3rem rgba(255, 255, 255, .025), 0 0 0 6rem rgba(255, 255, 255, .02);
            content: "";
        }

        .hero-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: .55rem;
            margin-bottom: 1.2rem;
            color: #e7c58e;
            font-size: .76rem;
            font-weight: 700;
            letter-spacing: .15em;
            text-transform: uppercase;
        }

        .hero-eyebrow::before {
            width: 1.5rem;
            height: 1px;
            background: currentColor;
            content: "";
        }

        .hero-panel h1 {
            max-width: 650px;
            margin-bottom: 1.2rem;
            color: #fff;
            font-size: clamp(2.6rem, 5vw, 4.5rem);
            line-height: 1.08;
        }

        .hero-panel h1 span { color: #e7c58e; }

        .hero-panel .hero-description {
            max-width: 520px;
            margin-bottom: 1.8rem;
            color: rgba(255, 255, 255, .78);
            font-size: 1.08rem;
            line-height: 1.75;
        }

        .hero-panel .btn-light { color: var(--forest); }
        .hero-panel .btn-outline-light { border-color: rgba(255, 255, 255, .42); }
        .hero-panel .btn-outline-light:hover { color: var(--forest); }

        .hero-art {
            position: relative;
            display: grid;
            min-height: 300px;
            place-items: center;
        }

        .hero-book {
            display: flex;
            width: min(230px, 70%);
            min-height: 280px;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 1rem;
            padding: 2rem 1.4rem;
            border: 1px solid rgba(255, 255, 255, .35);
            border-radius: .7rem 1rem 1rem .7rem;
            background: linear-gradient(145deg, #d7a45b, #b9783f);
            box-shadow: 16px 20px 35px rgba(8, 29, 24, .26), inset 8px 0 rgba(255, 255, 255, .13);
            color: #fff;
            text-align: center;
            transform: rotate(5deg);
        }

        .hero-book i { font-size: 3rem; opacity: .9; }
        .hero-book span { font-family: "Playfair Display", Georgia, serif; font-size: 1.55rem; line-height: 1.2; }

        .hero-note {
            position: absolute;
            right: 0;
            bottom: 1.1rem;
            padding: .85rem 1.1rem;
            border: 1px solid rgba(255, 255, 255, .2);
            border-radius: .8rem;
            background: rgba(255, 255, 255, .12);
            color: #fff;
            font-size: .88rem;
            backdrop-filter: blur(8px);
        }

        .hero-note i { margin-right: .4rem; color: #e7c58e; }

        .stats-grid { margin-top: -1rem; }

        .stat-card {
            display: flex;
            height: 100%;
            align-items: center;
            gap: 1rem;
            padding: 1.3rem;
            border: 1px solid rgba(32, 55, 47, .07);
            border-radius: 1rem;
            background: #fff;
            box-shadow: 0 8px 24px rgba(38, 58, 51, .05);
        }

        .stat-icon {
            display: grid;
            width: 3.2rem;
            height: 3.2rem;
            flex: 0 0 3.2rem;
            place-items: center;
            border-radius: 1rem;
            background: var(--sage);
            color: var(--forest-light);
            font-size: 1.25rem;
        }

        .stat-value { display: block; color: var(--ink); font-size: 1.65rem; font-weight: 700; line-height: 1.1; }
        .stat-label { color: var(--muted); font-size: .88rem; }
        .section-eyebrow { color: var(--forest-light); font-size: .75rem; font-weight: 700; letter-spacing: .14em; text-transform: uppercase; }

        /* Couverture dessinée en CSS : la couleur vient de la catégorie (base de données). */
        .book-cover {
            position: relative;
            height: 220px;
            overflow: hidden;
            background: #243a32;
        }

        .book-cover img {
            width: 100%;
            height: 100%;
            display: block;
            object-fit: cover;
        }

        .book-cover-overlay {
            position: absolute;
            inset: auto 0 0;
            display: flex;
            min-height: 35%;
            align-items: center;
            justify-content: center;
            padding: 16px;
            color: #fff;
            text-align: center;
            background: linear-gradient(transparent, rgba(10, 25, 20, .88));
        }

        .book-cover-large {
            height: 360px;
        }

        .book-title {
            font-family: "Playfair Display", Georgia, serif;
            font-size: 1.05rem;
            line-height: 1.35;
            text-shadow: 1px 2px 6px rgba(0, 0, 0, .35);
        }

        @media (max-width: 991.98px) {
            .navbar-nav { padding: .8rem 0; }
            .hero-art { min-height: 240px; }
            .hero-book { width: 170px; min-height: 215px; }
        }

        @media (max-width: 575.98px) {
            main { padding-top: 1.3rem !important; }
            .hero-panel { border-radius: 1rem; }
            .hero-panel h1 { font-size: 2.55rem; }
            .hero-art { min-height: 220px; }
            .hero-book { width: 155px; min-height: 195px; }
            .hero-note { right: -.2rem; bottom: .4rem; }
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary site-navbar">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="fas fa-book-open me-2"></i>BiblioTech
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                    aria-label="Ouvrir le menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                            <i class="fas fa-home"></i> Accueil
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('livres.*') ? 'active' : '' }}" href="{{ route('livres.index') }}">
                            <i class="fas fa-book"></i> Catalogue
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('nouveautes') ? 'active' : '' }}" href="{{ route('nouveautes') }}">
                            <i class="fas fa-bolt"></i> Nouveautés
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}" href="{{ route('categories.index') }}">
                            <i class="fas fa-list-ul"></i> Catégories
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('editeurs.*') ? 'active' : '' }}" href="{{ route('editeurs.index') }}">
                            <i class="fas fa-building"></i> Éditeurs
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('auteurs.*') ? 'active' : '' }}" href="{{ route('auteurs.index') }}">
                            <i class="fas fa-pen-nib"></i> Auteurs
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">
                            <i class="fas fa-info-circle"></i> À propos
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">
                            <i class="fas fa-envelope"></i> Contact
                        </a>
                    </li>
                </ul>

                <form class="d-none d-lg-flex nav-search me-lg-3" action="{{ route('livres.search') }}" method="GET" role="search">
                    <input class="form-control me-2" type="search" name="q" aria-label="Rechercher"
                           placeholder="Titre, auteur ou éditeur…" value="{{ request('q') }}">
                    <button class="btn btn-outline-light" type="submit" aria-label="Lancer la recherche">
                        <i class="fas fa-search"></i>
                    </button>
                </form>

                <div class="d-flex flex-column flex-lg-row align-items-lg-center gap-2 pb-3 pb-lg-0">
                    @guest
                        <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">
                            <i class="fas fa-right-to-bracket me-1"></i>Connexion
                        </a>
                        <a href="{{ route('register') }}" class="btn btn-light btn-sm">Créer un compte</a>
                    @else
                        <a href="{{ route('emprunts.mes') }}" class="nav-link text-white">
                            <i class="fas fa-book-reader me-1"></i>Mes emprunts
                        </a>
                        @if(auth()->user()->isStaff())
                            <a href="{{ route('gestion.livres.index') }}" class="nav-link text-white">
                                <i class="fas fa-screwdriver-wrench me-1"></i>Gestion
                            </a>
                            <a href="{{ route('gestion.editeurs.index') }}" class="nav-link text-white">
                                <i class="fas fa-building me-1"></i>Éditeurs
                            </a>
                            <a href="{{ route('gestion.auteurs.index') }}" class="nav-link text-white">
                                <i class="fas fa-pen-nib me-1"></i>Auteurs
                            </a>
                            <a href="{{ route('gestion.emprunts.retards') }}" class="nav-link text-white">
                                <i class="fas fa-clock me-1"></i>Retards
                            </a>
                        @endif
                        <span class="navbar-user">{{ auth()->user()->name }}</span>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-outline-light btn-sm">
                                <i class="fas fa-right-from-bracket me-1"></i>Déconnexion
                            </button>
                        </form>
                    @endguest
                </div>
            </div>
        </div>
    </nav>

    @if(isset($breadcrumbs) && count($breadcrumbs) > 0)
    <nav aria-label="Fil d'Ariane" class="site-breadcrumb">
        <div class="container">
            <ol class="breadcrumb py-3 mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Accueil</a></li>
                @foreach($breadcrumbs as $breadcrumb)
                    @if($loop->last || empty($breadcrumb['url']))
                        <li class="breadcrumb-item active" aria-current="page">{{ $breadcrumb['label'] }}</li>
                    @else
                        <li class="breadcrumb-item"><a href="{{ $breadcrumb['url'] }}">{{ $breadcrumb['label'] }}</a></li>
                    @endif
                @endforeach
            </ol>
        </div>
    </nav>
    @endif

    <main class="py-4">
        {{-- Messages « flash » : déposés en session par un contrôleur, affichés une seule fois --}}
        <div class="container">
            @if (session('success'))
                <div class="alert alert-success" role="status">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
            @endif
        </div>

        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container py-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span><i class="fas fa-book-open footer-mark me-2"></i>BiblioTech <span class="opacity-75">— médiathèque</span></span>
            <small>Un lieu pour lire, apprendre et rêver.</small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
