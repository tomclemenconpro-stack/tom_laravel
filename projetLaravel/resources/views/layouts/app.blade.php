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

        .category-hero {
            position: relative;
            min-height: 260px;
            margin-top: -1.3rem;
            overflow: hidden;
            color: #fff;
            background:
                radial-gradient(circle at 85% 20%, rgba(255, 255, 255, .18), transparent 18%),
                linear-gradient(135deg, var(--category-color) 0%, color-mix(in srgb, var(--category-color) 65%, #10271f) 100%);
        }

        .category-hero-pattern {
            position: absolute;
            inset: 0;
            opacity: .12;
            background-image:
                linear-gradient(30deg, transparent 48%, #fff 49%, #fff 51%, transparent 52%),
                linear-gradient(150deg, transparent 48%, #fff 49%, #fff 51%, transparent 52%);
            background-size: 58px 58px;
        }

        .category-hero-content {
            position: relative;
            max-width: 1320px;
            min-height: 260px;
            margin: 0 auto;
            padding: 44px 24px;
            display: grid;
            grid-template-columns: 92px minmax(0, 1fr) auto;
            align-items: center;
            gap: 28px;
        }

        .category-icon {
            width: 92px;
            height: 92px;
            display: grid;
            place-items: center;
            border: 1px solid rgba(255, 255, 255, .42);
            border-radius: 50%;
            background: rgba(255, 255, 255, .14);
            backdrop-filter: blur(8px);
            font-size: 2.25rem;
        }

        .category-kicker {
            margin-bottom: 6px;
            font-size: .72rem;
            font-weight: 800;
            letter-spacing: .16em;
            text-transform: uppercase;
        }

        .category-hero h1 {
            margin: 0 0 8px;
            font-family: "Playfair Display", Georgia, serif;
            font-size: clamp(2.3rem, 5vw, 4.5rem);
            line-height: 1;
        }

        .category-description {
            max-width: 650px;
            margin: 0;
            color: rgba(255, 255, 255, .82);
        }

        .category-stats {
            display: flex;
            gap: 12px;
        }

        .category-stats div {
            min-width: 110px;
            padding: 16px;
            border: 1px solid rgba(255, 255, 255, .24);
            border-radius: 8px;
            background: rgba(12, 35, 28, .28);
            text-align: center;
        }

        .category-stats strong,
        .category-stats span { display: block; }
        .category-stats strong { font-size: 1.65rem; line-height: 1; }
        .category-stats span { margin-top: 7px; font-size: .78rem; color: rgba(255, 255, 255, .78); }

        .category-count {
            padding: 8px 12px;
            border-radius: 999px;
            background: #edf1ee;
            color: var(--forest-light);
            font-size: .82rem;
            font-weight: 700;
        }

        .category-index { row-gap: 0; }

        .category-card {
            position: relative;
            min-height: 260px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
            padding: 24px;
            border-radius: 8px;
            color: #fff;
            text-decoration: none;
            background:
                radial-gradient(circle at 100% 0, rgba(255, 255, 255, .22), transparent 30%),
                linear-gradient(145deg, var(--category-color), color-mix(in srgb, var(--category-color) 55%, #15372e));
            box-shadow: 0 10px 24px rgba(31, 45, 38, .10);
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .category-card:hover {
            color: #fff;
            transform: translateY(-5px);
            box-shadow: 0 18px 34px rgba(31, 45, 38, .18);
        }

        .category-card-pattern {
            position: absolute;
            right: -35px;
            top: -35px;
            width: 130px;
            height: 130px;
            border: 18px solid rgba(255, 255, 255, .10);
            border-radius: 50%;
        }

        .category-card-icon {
            position: relative;
            width: 52px;
            height: 52px;
            display: grid;
            place-items: center;
            border: 1px solid rgba(255, 255, 255, .34);
            border-radius: 50%;
            background: rgba(255, 255, 255, .12);
            font-size: 1.25rem;
        }

        .category-card-body { position: relative; }
        .category-card h2 {
            margin: 22px 0 8px;
            font-family: "Playfair Display", Georgia, serif;
            font-size: 1.45rem;
        }

        .category-card p {
            min-height: 42px;
            margin-bottom: 18px;
            color: rgba(255, 255, 255, .78);
            font-size: .86rem;
        }

        .home-feature-heading h2,
        .catalogue-header h1,
        .nouveautes-hero h1 {
            font-family: "Playfair Display", Georgia, serif;
        }

        .home-feature-grid .card,
        .nouveautes-grid .card,
        .catalogue-grid .card {
            border: 0;
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .home-feature-grid .card:hover,
        .nouveautes-grid .card:hover,
        .catalogue-grid .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 18px 34px rgba(31, 45, 38, .14) !important;
        }

        .catalogue-header {
            min-height: 190px;
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 24px;
            padding: 42px;
            border-radius: 8px;
            color: #fff;
            background:
                linear-gradient(90deg, rgba(23, 63, 53, .96), rgba(40, 98, 79, .76)),
                repeating-linear-gradient(135deg, transparent 0 14px, rgba(255,255,255,.06) 14px 15px);
        }

        .catalogue-header h1 {
            margin: 0;
            font-size: clamp(2.5rem, 6vw, 4.5rem);
            line-height: 1;
        }

        .catalogue-header .section-eyebrow { color: #e7c58e; }

        .catalogue-search {
            width: min(430px, 46%);
            height: 58px;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 7px 8px 7px 18px;
            border: 1px solid rgba(255,255,255,.26);
            border-radius: 8px;
            background: rgba(255,255,255,.12);
            backdrop-filter: blur(8px);
        }

        .catalogue-search input {
            min-width: 0;
            flex: 1;
            border: 0;
            outline: 0;
            background: transparent;
            color: #fff;
        }

        .catalogue-search input::placeholder { color: rgba(255,255,255,.72); }

        .catalogue-search button {
            width: 42px;
            height: 42px;
            border: 0;
            border-radius: 6px;
            background: #e7c58e;
            color: var(--forest);
        }

        .catalogue-metrics {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            border: 1px solid rgba(32,55,47,.08);
            border-radius: 8px;
            background: #fff;
        }

        .catalogue-metrics div {
            display: flex;
            align-items: baseline;
            gap: 8px;
            padding: 18px 24px;
            border-right: 1px solid rgba(32,55,47,.08);
        }

        .catalogue-metrics div:last-child { border-right: 0; }
        .catalogue-metrics strong { font-size: 1.55rem; }
        .catalogue-metrics span { color: var(--muted); font-size: .85rem; }

        .catalogue-filters {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .catalogue-filter {
            min-height: 38px;
            padding: 7px 14px;
            border: 1px solid #dce3dd;
            border-radius: 999px;
            background: #fff;
            color: var(--ink);
            font-size: .82rem;
            font-weight: 700;
        }

        .catalogue-filter.active,
        .catalogue-filter:hover {
            border-color: var(--filter-color, var(--forest-light));
            background: var(--filter-color, var(--forest-light));
            color: #fff;
        }

        .catalogue-item.hidden-item { display: none; }

        .nouveautes-hero {
            min-height: 280px;
            display: grid;
            grid-template-columns: 100px minmax(0, 1fr) auto;
            align-items: center;
            gap: 28px;
            padding: 44px;
            border-radius: 8px;
            color: #fff;
            background:
                linear-gradient(125deg, rgba(23,63,53,.98), rgba(40,98,79,.82)),
                radial-gradient(circle at 80% 20%, #e7c58e, transparent 28%);
        }

        .nouveautes-mark {
            width: 100px;
            height: 100px;
            display: grid;
            place-items: center;
            border: 1px solid rgba(255,255,255,.32);
            border-radius: 50%;
            background: rgba(255,255,255,.10);
            font-size: 2.2rem;
            color: #e7c58e;
        }

        .nouveautes-kicker { margin: 0 0 8px; color: #e7c58e; font-size: .75rem; font-weight: 800; letter-spacing: .15em; text-transform: uppercase; }
        .nouveautes-hero h1 { margin: 0 0 10px; font-size: clamp(2.8rem, 7vw, 5rem); line-height: 1; }
        .nouveautes-hero p:last-child { max-width: 650px; margin: 0; color: rgba(255,255,255,.78); }

        .nouveautes-link {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 13px 16px;
            border: 1px solid rgba(255,255,255,.28);
            border-radius: 8px;
            color: #fff;
            text-decoration: none;
        }

        .nouveautes-link:hover { background: rgba(255,255,255,.10); color: #fff; }
        .nouveautes-count { padding: 8px 12px; border-radius: 999px; background: #edf1ee; color: var(--forest-light); font-size: .82rem; font-weight: 700; }

        .editeurs-hero,
        .editeur-profile-hero {
            min-height: 260px;
            display: grid;
            grid-template-columns: 100px minmax(0, 1fr) auto;
            align-items: center;
            gap: 28px;
            padding: 44px;
            border-radius: 8px;
            color: #fff;
            background:
                radial-gradient(circle at 82% 18%, rgba(231, 197, 142, .20), transparent 22%),
                linear-gradient(125deg, #173f35, #28624f);
        }

        .editeurs-hero-mark,
        .editeur-profile-mark {
            width: 100px;
            height: 100px;
            display: grid;
            place-items: center;
            border: 1px solid rgba(255, 255, 255, .32);
            border-radius: 50%;
            background: rgba(255, 255, 255, .10);
            color: #e7c58e;
            font-family: "Playfair Display", Georgia, serif;
            font-size: 2.3rem;
            font-weight: 700;
        }

        .editeurs-kicker,
        .editeur-profile-kicker {
            margin: 0 0 8px;
            color: #e7c58e;
            font-size: .75rem;
            font-weight: 800;
            letter-spacing: .15em;
            text-transform: uppercase;
        }

        .editeurs-hero h1,
        .editeur-profile-hero h1 {
            margin: 0 0 10px;
            font-family: "Playfair Display", Georgia, serif;
            font-size: clamp(2.6rem, 6vw, 4.8rem);
            line-height: 1;
        }

        .editeurs-hero p:last-child { margin: 0; color: rgba(255,255,255,.78); }

        .editeurs-hero-stat,
        .editeur-profile-stats {
            display: flex;
            gap: 10px;
        }

        .editeurs-hero-stat {
            min-width: 180px;
            flex-direction: column;
            align-items: flex-end;
        }

        .editeurs-hero-stat strong { font-size: 3rem; line-height: 1; }
        .editeurs-hero-stat span { color: rgba(255,255,255,.72); font-size: .82rem; }

        .editeur-ranking {
            overflow: hidden;
            border: 1px solid rgba(32,55,47,.10);
            border-radius: 8px;
            background: #fff;
        }

        .editeur-ranking-row {
            min-height: 76px;
            display: grid;
            grid-template-columns: 64px minmax(0, 1fr) 100px 20px;
            align-items: center;
            gap: 16px;
            padding: 10px 18px;
            border-bottom: 1px solid rgba(32,55,47,.08);
            color: var(--ink);
            text-decoration: none;
        }

        .editeur-ranking-row:last-child { border-bottom: 0; }
        .editeur-ranking-row:hover { background: #f4f7f5; color: var(--forest); }
        .editeur-ranking-row.is-leading { background: #173f35; color: #fff; }
        .editeur-ranking-row.is-leading:hover { background: #1d4d40; color: #fff; }

        .editeur-ranking-position {
            width: 44px;
            height: 44px;
            display: grid;
            place-items: center;
        }

        .editeur-ranking-position span {
            font-family: "Playfair Display", Georgia, serif;
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--forest-light);
        }

        .editeur-ranking-row.is-leading .editeur-ranking-position span { color: #e7c58e; }

        .editeur-ranking-main {
            min-width: 0;
        }

        .editeur-ranking-main strong {
            display: block;
            overflow-wrap: anywhere;
            font-size: 1rem;
            line-height: 1.3;
        }

        .editeur-ranking-bar {
            height: 6px;
            margin-top: 9px;
            overflow: hidden;
            border-radius: 999px;
            background: #e6ece8;
        }

        .editeur-ranking-row.is-leading .editeur-ranking-bar { background: rgba(255,255,255,.18); }

        .editeur-ranking-bar span {
            height: 100%;
            display: block;
            border-radius: 999px;
            background: var(--forest-light);
        }

        .editeur-ranking-row.is-leading .editeur-ranking-bar span { background: #e7c58e; }

        .editeur-ranking-count {
            text-align: right;
        }

        .editeur-ranking-count strong,
        .editeur-ranking-count span { display: block; }
        .editeur-ranking-count strong { font-size: 1.35rem; line-height: 1; }
        .editeur-ranking-count span { margin-top: 5px; color: var(--muted); font-size: .78rem; }
        .editeur-ranking-row.is-leading .editeur-ranking-count span { color: rgba(255,255,255,.72); }
        .editeur-ranking-arrow { font-size: .75rem; }

        .contact-hero {
            min-height: 240px;
            display: grid;
            grid-template-columns: 92px minmax(0, 1fr);
            align-items: center;
            gap: 28px;
            padding: 42px;
            border-radius: 8px;
            color: #fff;
            background:
                radial-gradient(circle at 82% 18%, rgba(231,197,142,.18), transparent 22%),
                linear-gradient(125deg, #173f35, #28624f);
        }

        .contact-hero-icon {
            width: 92px;
            height: 92px;
            display: grid;
            place-items: center;
            border: 1px solid rgba(255,255,255,.32);
            border-radius: 50%;
            background: rgba(255,255,255,.10);
            color: #e7c58e;
            font-size: 2.1rem;
        }

        .contact-kicker {
            margin: 0 0 8px;
            color: #e7c58e;
            font-size: .75rem;
            font-weight: 800;
            letter-spacing: .15em;
            text-transform: uppercase;
        }

        .contact-hero h1 {
            margin: 0 0 10px;
            font-family: "Playfair Display", Georgia, serif;
            font-size: clamp(2.8rem, 6vw, 4.8rem);
            line-height: 1;
        }

        .contact-hero p:last-child { margin: 0; color: rgba(255,255,255,.78); }

        .contact-details {
            overflow: hidden;
            border: 1px solid rgba(32,55,47,.08);
            border-radius: 8px;
            background: #fff;
        }

        .contact-details section {
            display: grid;
            grid-template-columns: 44px minmax(0, 1fr);
            gap: 14px;
            padding: 22px;
            border-bottom: 1px solid rgba(32,55,47,.08);
        }

        .contact-details section:last-child { border-bottom: 0; }
        .contact-detail-icon { width: 44px; height: 44px; display: grid; place-items: center; border-radius: 50%; background: var(--sage); color: var(--forest-light); }
        .contact-details h2 { margin: 2px 0 12px; font-family: "Playfair Display", Georgia, serif; font-size: 1.05rem; }
        .contact-details p { margin: 0 0 10px; color: var(--muted); font-size: .86rem; line-height: 1.55; }
        .contact-details a { color: var(--forest-light); font-size: .84rem; font-weight: 700; text-decoration: none; }
        .contact-details dl { margin: 0; }
        .contact-details dl div { display: grid; grid-template-columns: 1fr auto; gap: 12px; padding: 7px 0; border-top: 1px solid rgba(32,55,47,.06); }
        .contact-details dt { color: var(--muted); font-size: .78rem; }
        .contact-details dd { margin: 0; text-align: right; font-size: .78rem; font-weight: 700; }

        .contact-form-card {
            padding: 32px;
            border: 1px solid rgba(32,55,47,.08);
            border-radius: 8px;
            background: #fff;
            box-shadow: 0 10px 28px rgba(38,58,51,.06);
        }

        .contact-form-heading { margin-bottom: 24px; }
        .contact-form-heading h2 { margin: 0 0 6px; font-family: "Playfair Display", Georgia, serif; font-size: 2rem; }
        .contact-form-heading p:last-child { margin: 0; color: var(--muted); font-size: .85rem; }
        .contact-submit { display: inline-flex; align-items: center; gap: 10px; }

        .editeur-top-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 12px;
        }

        .editeur-top-item { min-width: 0; }

        .editeur-top-card {
            min-height: 190px;
            display: grid;
            grid-template-columns: 42px minmax(0, 1fr);
            align-items: end;
            gap: 12px;
            position: relative;
            padding: 22px 18px;
            border: 1px solid rgba(32,55,47,.08);
            border-radius: 8px;
            background: #fff;
            color: var(--ink);
            text-decoration: none;
            box-shadow: 0 8px 24px rgba(38,58,51,.05);
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .editeur-top-card:hover { transform: translateY(-4px); box-shadow: 0 16px 30px rgba(38,58,51,.12); color: var(--ink); }
        .editeur-top-card.is-leading { background: var(--forest); color: #fff; }
        .editeur-top-rank { align-self: start; font-family: "Playfair Display", Georgia, serif; font-size: 2.8rem; line-height: 1; color: var(--forest-light); }
        .editeur-top-label { color: #5f756b; font-size: .72rem; font-weight: 800; letter-spacing: .08em; text-transform: uppercase; }
        .editeur-top-card.is-leading .editeur-top-label { color: #e7c58e; }
        .editeur-top-card h3 { margin: 8px 0 6px; max-width: 100%; overflow-wrap: anywhere; font-size: 1.08rem; line-height: 1.25; }
        .editeur-top-card p { margin: 0; color: #52685f; font-size: .9rem; font-weight: 700; }
        .editeur-top-card.is-leading .editeur-top-rank { color: #e7c58e; }
        .editeur-top-card.is-leading p { color: rgba(255,255,255,.82); }
        .editeur-top-arrow { position: absolute; right: 16px; top: 16px; font-size: .75rem; }

        .editeurs-count {
            padding: 8px 12px;
            border-radius: 999px;
            background: #edf1ee;
            color: var(--forest-light);
            font-size: .82rem;
            font-weight: 700;
        }

        .editeur-directory {
            overflow: hidden;
            border: 1px solid rgba(32,55,47,.08);
            border-radius: 8px;
            background: #fff;
        }

        .editeur-directory-row {
            min-height: 82px;
            display: grid;
            grid-template-columns: 52px minmax(0, 1fr) 110px 20px;
            align-items: center;
            gap: 16px;
            padding: 14px 18px;
            border-bottom: 1px solid rgba(32,55,47,.08);
            color: var(--ink);
            text-decoration: none;
            transition: background .2s ease;
        }

        .editeur-directory-row:last-child { border-bottom: 0; }
        .editeur-directory-row:hover { background: #f4f7f5; color: var(--forest); }

        .editeur-monogram {
            width: 52px;
            height: 52px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: var(--sage);
            color: var(--forest-light);
            font-family: "Playfair Display", Georgia, serif;
            font-size: 1.35rem;
            font-weight: 700;
        }

        .editeur-directory-name strong,
        .editeur-directory-name span,
        .editeur-directory-count strong,
        .editeur-directory-count span { display: block; }
        .editeur-directory-name span,
        .editeur-directory-count span { color: var(--muted); font-size: .82rem; }
        .editeur-directory-count { text-align: right; }
        .editeur-directory-count strong { font-size: 1.2rem; }
        .editeurs-empty { padding: 36px; color: var(--muted); text-align: center; }

        .editeur-profile-meta { display: flex; flex-wrap: wrap; gap: 18px; color: rgba(255,255,255,.78); }
        .editeur-profile-meta i { margin-right: 7px; }
        .editeur-profile-meta a { color: #e7c58e; text-decoration: none; }

        .editeur-profile-stats div {
            min-width: 110px;
            padding: 14px;
            border: 1px solid rgba(255,255,255,.22);
            border-radius: 8px;
            background: rgba(12,35,28,.22);
            text-align: center;
        }

        .editeur-profile-stats strong,
        .editeur-profile-stats span { display: block; }
        .editeur-profile-stats strong { font-size: 1.55rem; }
        .editeur-profile-stats span { margin-top: 4px; color: rgba(255,255,255,.72); font-size: .78rem; }

        .auteurs-hero,
        .auteur-profile-hero {
            min-height: 260px;
            display: grid;
            grid-template-columns: 100px minmax(0, 1fr) auto;
            align-items: center;
            gap: 28px;
            padding: 44px;
            border-radius: 8px;
            color: #fff;
            background:
                radial-gradient(circle at 82% 18%, rgba(231, 197, 142, .20), transparent 22%),
                linear-gradient(125deg, #173f35, #28624f);
        }

        .auteurs-hero-mark,
        .auteur-profile-mark {
            width: 100px;
            height: 100px;
            display: grid;
            place-items: center;
            border: 1px solid rgba(255,255,255,.32);
            border-radius: 50%;
            background: rgba(255,255,255,.10);
            color: #e7c58e;
            font-family: "Playfair Display", Georgia, serif;
            font-size: 2.3rem;
            font-weight: 700;
        }

        .auteurs-kicker,
        .auteur-profile-kicker {
            margin: 0 0 8px;
            color: #e7c58e;
            font-size: .75rem;
            font-weight: 800;
            letter-spacing: .15em;
            text-transform: uppercase;
        }

        .auteurs-hero h1,
        .auteur-profile-hero h1 {
            margin: 0 0 10px;
            font-family: "Playfair Display", Georgia, serif;
            font-size: clamp(2.6rem, 6vw, 4.8rem);
            line-height: 1;
        }

        .auteurs-hero p:last-child { margin: 0; color: rgba(255,255,255,.78); }

        .auteurs-hero-stat {
            min-width: 180px;
            display: flex;
            flex-direction: column;
            align-items: flex-end;
        }

        .auteurs-hero-stat strong { font-size: 3rem; line-height: 1; }
        .auteurs-hero-stat span { color: rgba(255,255,255,.72); font-size: .82rem; }
        .auteurs-count { padding: 8px 12px; border-radius: 999px; background: #edf1ee; color: var(--forest-light); font-size: .82rem; font-weight: 700; }

        .auteur-card {
            min-height: 210px;
            display: grid;
            grid-template-columns: 72px minmax(0, 1fr);
            gap: 18px;
            padding: 22px;
            border: 1px solid rgba(32,55,47,.08);
            border-radius: 8px;
            background: #fff;
            color: var(--ink);
            text-decoration: none;
            box-shadow: 0 8px 24px rgba(38,58,51,.05);
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .auteur-card:hover { transform: translateY(-5px); box-shadow: 0 16px 32px rgba(38,58,51,.12); color: var(--forest); }

        .auteur-card-monogram {
            width: 72px;
            height: 72px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: var(--sage);
            color: var(--forest-light);
            font-family: "Playfair Display", Georgia, serif;
            font-size: 1.5rem;
            font-weight: 700;
        }

        .auteur-card-content { display: flex; min-width: 0; flex-direction: column; }
        .auteur-card-kicker { color: var(--forest-light); font-size: .68rem; font-weight: 800; letter-spacing: .12em; text-transform: uppercase; }
        .auteur-card h2 { margin: 5px 0 6px; font-family: "Playfair Display", Georgia, serif; font-size: 1.25rem; }
        .auteur-card p { margin: 0; color: var(--muted); font-size: .82rem; }

        .auteur-card-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: auto;
            padding-top: 16px;
            border-top: 1px solid rgba(32,55,47,.08);
            font-size: .82rem;
            font-weight: 700;
        }

        .auteurs-empty { min-height: 220px; display: grid; place-items: center; border: 1px dashed #ccd5cf; border-radius: 8px; color: var(--muted); }

        .auteur-profile-meta { display: flex; flex-wrap: wrap; gap: 18px; color: rgba(255,255,255,.78); }
        .auteur-profile-meta i { margin-right: 7px; }

        .auteur-profile-stats { display: flex; gap: 10px; }
        .auteur-profile-stats div { min-width: 110px; padding: 14px; border: 1px solid rgba(255,255,255,.22); border-radius: 8px; background: rgba(12,35,28,.22); text-align: center; }
        .auteur-profile-stats strong,
        .auteur-profile-stats span { display: block; }
        .auteur-profile-stats strong { font-size: 1.55rem; }
        .auteur-profile-stats span { margin-top: 4px; color: rgba(255,255,255,.72); font-size: .78rem; }

        .auteur-biography { max-width: 900px; padding: 28px 32px; border-left: 3px solid var(--gold); background: #fff; }
        .auteur-biography > p:last-child { margin: 0; color: var(--muted); line-height: 1.75; }

        .category-card-meta {
            display: flex;
            justify-content: space-between;
            gap: 8px;
            padding-top: 12px;
            border-top: 1px solid rgba(255, 255, 255, .20);
            font-size: .78rem;
            font-weight: 700;
        }

        .category-books .card { border: 0; transition: transform .2s ease, box-shadow .2s ease; }
        .category-books .card:hover { transform: translateY(-4px); box-shadow: 0 16px 32px rgba(31, 45, 38, .14) !important; }

        .category-empty {
            min-height: 220px;
            display: grid;
            place-items: center;
            align-content: center;
            border: 1px dashed #ccd5cf;
            border-radius: 8px;
            background: #fff;
            text-align: center;
        }

        .category-empty i { margin-bottom: 12px; color: var(--category-color, var(--forest-light)); font-size: 2rem; }

        @media (max-width: 991.98px) {
            .navbar-nav { padding: .8rem 0; }
            .catalogue-header {
                align-items: flex-start;
                flex-direction: column;
                justify-content: center;
            }

            .catalogue-search {
                width: 100%;
            }

            .nouveautes-hero {
                grid-template-columns: 80px minmax(0, 1fr);
            }

            .nouveautes-mark {
                width: 80px;
                height: 80px;
            }

            .nouveautes-link {
                grid-column: 2;
                justify-self: start;
            }
            .hero-art { min-height: 240px; }
            .hero-book { width: 170px; min-height: 215px; }
        }

        @media (max-width: 991.98px) {
            .editeur-top-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }

            .auteurs-hero,
            .auteur-profile-hero {
                grid-template-columns: 82px minmax(0, 1fr);
            }

            .auteurs-hero-mark,
            .auteur-profile-mark {
                width: 82px;
                height: 82px;
                font-size: 1.9rem;
            }

            .auteurs-hero-stat,
            .auteur-profile-stats {
                grid-column: 2;
                justify-self: start;
            }

            .editeurs-hero,
            .editeur-profile-hero {
                grid-template-columns: 82px minmax(0, 1fr);
            }

            .editeurs-hero-mark,
            .editeur-profile-mark {
                width: 82px;
                height: 82px;
                font-size: 1.9rem;
            }

            .editeurs-hero-stat,
            .editeur-profile-stats {
                grid-column: 2;
                justify-self: start;
            }

            .category-hero-content {
                grid-template-columns: 72px minmax(0, 1fr);
            }

            .category-icon {
                width: 72px;
                height: 72px;
                font-size: 1.75rem;
            }

            .category-stats {
                grid-column: 2;
            }
        }

        @media (max-width: 575.98px) {
            .contact-hero {
                grid-template-columns: 1fr;
                gap: 16px;
                padding: 28px 20px;
            }

            .contact-hero-icon {
                width: 64px;
                height: 64px;
                font-size: 1.5rem;
            }

            .contact-form-card {
                padding: 22px 16px;
            }

            .contact-details dl div {
                grid-template-columns: 1fr;
                gap: 4px;
            }

            .contact-details dd {
                text-align: left;
            }

            .editeur-ranking-row {
                grid-template-columns: 44px minmax(0, 1fr) 68px;
                gap: 10px;
                padding: 10px 12px;
            }

            .editeur-ranking-position { width: 44px; }
            .editeur-ranking-arrow { display: none; }
            .editeur-ranking-count { grid-column: 3; }
            .editeur-top-grid { grid-template-columns: 1fr; }
            .auteurs-hero,
            .auteur-profile-hero {
                grid-template-columns: 1fr;
                gap: 16px;
                padding: 28px 20px;
            }

            .auteurs-hero-mark,
            .auteur-profile-mark {
                width: 64px;
                height: 64px;
            }

            .auteurs-hero-stat,
            .auteur-profile-stats {
                grid-column: 1;
                align-items: flex-start;
            }

            .auteur-profile-stats div { flex: 1; min-width: 0; }

            .auteur-card {
                grid-template-columns: 60px minmax(0, 1fr);
                padding: 18px;
            }

            .auteur-card-monogram {
                width: 60px;
                height: 60px;
            }

            .editeurs-hero,
            .editeur-profile-hero {
                grid-template-columns: 1fr;
                gap: 16px;
                padding: 28px 20px;
            }

            .editeurs-hero-mark,
            .editeur-profile-mark {
                width: 64px;
                height: 64px;
            }

            .editeurs-hero-stat,
            .editeur-profile-stats {
                grid-column: 1;
                align-items: flex-start;
            }

            .editeur-profile-stats div {
                flex: 1;
                min-width: 0;
            }

            .editeur-directory-row {
                grid-template-columns: 44px minmax(0, 1fr) 18px;
                gap: 12px;
                padding: 12px;
            }

            .editeur-monogram {
                width: 44px;
                height: 44px;
            }

            .editeur-directory-count {
                display: none;
            }

            .catalogue-header {
                min-height: 220px;
                padding: 28px 20px;
            }

            .catalogue-metrics {
                grid-template-columns: 1fr;
            }

            .catalogue-metrics div {
                border-right: 0;
                border-bottom: 1px solid rgba(32,55,47,.08);
            }

            .catalogue-metrics div:last-child {
                border-bottom: 0;
            }

            .nouveautes-hero {
                grid-template-columns: 1fr;
                gap: 18px;
                padding: 28px 20px;
            }

            .nouveautes-mark {
                width: 64px;
                height: 64px;
                font-size: 1.5rem;
            }

            .nouveautes-link {
                grid-column: 1;
            }

            .category-hero-content {
                grid-template-columns: 1fr;
                gap: 16px;
                padding-top: 34px;
            }

            .category-icon {
                width: 58px;
                height: 58px;
            }

            .category-stats {
                grid-column: 1;
            }

            .category-stats div {
                flex: 1;
                min-width: 0;
            }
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
