@extends('layouts.app', [
    'title' => 'Auteurs',
    'breadcrumbs' => [['label' => 'Auteurs', 'url' => null]],
])

@section('content')
@php
    $totalAuteurs = $auteurs->total();
@endphp

<div class="container auteurs-page">
    <section class="auteurs-hero mb-5">
        <div class="auteurs-hero-mark"><i class="fas fa-feather-pointed"></i></div>
        <div>
            <p class="auteurs-kicker">Écrivaines et écrivains</p>
            <h1>Les auteurs</h1>
            <p>Découvrez les voix derrière les ouvrages du catalogue.</p>
        </div>
        <div class="auteurs-hero-stat">
            <strong>{{ $totalAuteurs }}</strong>
            <span>auteur{{ $totalAuteurs > 1 ? 's' : '' }} référencé{{ $totalAuteurs > 1 ? 's' : '' }}</span>
        </div>
    </section>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <p class="section-eyebrow mb-2">Répertoire</p>
            <h2 class="h3 fw-bold mb-0">Tous les auteurs</h2>
        </div>
        <span class="auteurs-count">{{ $totalAuteurs }} auteur{{ $totalAuteurs > 1 ? 's' : '' }}</span>
    </div>
    <div class="row auteurs-grid">
        @forelse($auteurs as $auteur)
            @php
                $initiales = collect([$auteur->prenom, $auteur->nom])
                    ->filter()
                    ->map(fn ($partie) => mb_strtoupper(mb_substr(trim($partie), 0, 1)))
                    ->take(2)
                    ->implode('');
            @endphp
            <div class="col-md-6 col-lg-4 mb-4">
                <a class="auteur-card" href="{{ route('auteurs.show', $auteur) }}">
                    <div class="auteur-card-monogram">{{ $initiales ?: 'A' }}</div>
                    <div class="auteur-card-content">
                        <span class="auteur-card-kicker">Auteur</span>
                        <h2>{{ $auteur->nom_complet }}</h2>
                        <p>{{ $auteur->nationalite ?: 'Nationalité non renseignée' }}</p>
                        <div class="auteur-card-footer">
                            <span>{{ $auteur->livres_count }} livre{{ $auteur->livres_count > 1 ? 's' : '' }}</span>
                            <i class="fas fa-arrow-right"></i>
                        </div>
                    </div>
                </a>
            </div>
        @empty
            <div class="col-12"><div class="auteurs-empty">Aucun auteur enregistré.</div></div>
        @endforelse
    </div>
    {{ $auteurs->links() }}
</div>
@endsection
