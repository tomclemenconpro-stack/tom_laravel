@extends('layouts.app', ['title' => 'Accueil'])

@section('content')
<div class="container home-page">
    <section class="hero-panel mb-5">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <p class="hero-eyebrow">La médiathèque en ligne</p>
                <h1>Des histoires<br><span>à vivre sans limite.</span></h1>
                <p class="hero-description">
                    Romans, enquêtes, voyages et découvertes : trouvez le prochain livre qui vous fera
                    oublier l’heure.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('livres.index') }}" class="btn btn-light btn-lg">
                        <i class="fas fa-book-open me-2"></i>Explorer le catalogue
                    </a>
                    <a href="{{ route('categories.index') }}" class="btn btn-outline-light btn-lg">
                        Nos catégories
                    </a>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="hero-art" aria-hidden="true">
                    <div class="hero-book">
                        <i class="fas fa-book-open"></i>
                        <span>Votre prochaine histoire commence ici</span>
                    </div>
                    <div class="hero-note"><i class="fas fa-sparkles"></i>À lire sans modération</div>
                </div>
            </div>
        </div>
    </section>

    <div class="row stats-grid g-3 mb-5">
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-book"></i></div>
                <div><span class="stat-value">{{ $stats['totalLivres'] }}</span><span class="stat-label">Livres au catalogue</span></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-bookmark"></i></div>
                <div><span class="stat-value">{{ $stats['livresDisponibles'] }}</span><span class="stat-label">Disponibles aujourd’hui</span></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-layer-group"></i></div>
                <div><span class="stat-value">{{ $stats['totalCategories'] }}</span><span class="stat-label">Univers à explorer</span></div>
            </div>
        </div>
    </div>

    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4 home-feature-heading">
        <div>
            <p class="section-eyebrow mb-2">Le coin des nouveautés</p>
            <h2 class="mb-0">À découvrir en ce moment</h2>
        </div>
        <a href="{{ route('livres.index') }}" class="btn btn-outline-primary">
            Tout le catalogue <i class="fas fa-arrow-right ms-2"></i>
        </a>
    </div>

    <div class="row g-4 home-feature-grid">
        @forelse($livresEnVedette as $livre)
            <div class="col-md-4"><x-livre-card :livre="$livre" /></div>
        @empty
            <div class="col-12">
                <div class="alert alert-info shadow-sm">
                    Le catalogue est vide. Lancez <code>php artisan migrate:fresh --seed</code> pour le remplir.
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection
