@extends('layouts.app', [
    'title' => 'Nouveautés',
    'breadcrumbs' => [['label' => 'Nouveautés', 'url' => null]],
])

@section('content')
<div class="container nouveautes-page">
    <section class="nouveautes-hero mb-5">
        <div class="nouveautes-mark"><i class="fas fa-bolt"></i></div>
        <div>
            <p class="nouveautes-kicker">Sélection récente</p>
            <h1>Les nouveautés</h1>
            <p>Les ouvrages qui viennent enrichir les étagères de la médiathèque.</p>
        </div>
        <a href="{{ route('livres.index') }}" class="nouveautes-link">
            Voir tout le catalogue <i class="fas fa-arrow-right"></i>
        </a>
    </section>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <p class="section-eyebrow mb-2">À découvrir maintenant</p>
            <h2 class="h3 fw-bold mb-0">Derniers arrivages</h2>
        </div>
        <span class="nouveautes-count">{{ count($livres) }} nouveauté{{ count($livres) > 1 ? 's' : '' }}</span>
    </div>

    <div class="row g-4 nouveautes-grid">
        @forelse($livres as $livre)
            <div class="col-md-6 col-lg-4"><x-livre-card :livre="$livre" /></div>
        @empty
            <div class="col-12">
                <div class="card">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-book-open fa-2x text-primary mb-3"></i>
                        <h2 class="h4">Pas encore de nouveautés disponibles</h2>
                        <p class="text-muted mb-0">Revenez bientôt découvrir les prochains livres.</p>
                    </div>
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection
