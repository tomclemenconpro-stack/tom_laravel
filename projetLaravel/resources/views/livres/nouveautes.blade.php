@extends('layouts.app', [
    'title' => 'Nouveautés',
    'breadcrumbs' => [['label' => 'Nouveautés', 'url' => null]],
])

@section('content')
<div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
            <p class="section-eyebrow mb-2">Fraîchement arrivés</p>
            <h1 class="mb-1">Les nouveautés</h1>
            <p class="text-muted mb-0">Les six derniers livres disponibles à découvrir.</p>
        </div>
        <a href="{{ route('livres.index') }}" class="btn btn-outline-primary">
            Tout le catalogue <i class="fas fa-arrow-right ms-2"></i>
        </a>
    </div>

    <div class="row g-4">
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
