@extends('layouts.app', [
    'title' => $auteur->nom_complet,
    'breadcrumbs' => [
        ['label' => 'Auteurs', 'url' => null],
        ['label' => $auteur->nom_complet, 'url' => null],
    ],
])

@section('content')
@php
    $nbLivres = $auteur->livres->count();
    $nbDisponibles = $auteur->livres->where('disponible', true)->count();
    $initiales = collect([$auteur->prenom, $auteur->nom])
        ->filter()
        ->map(fn ($partie) => mb_strtoupper(mb_substr(trim($partie), 0, 1)))
        ->take(2)
        ->implode('') ?: 'A';
@endphp

<div class="container auteur-profile-page">
    <section class="auteur-profile-hero mb-5">
        <div class="auteur-profile-mark">{{ $initiales }}</div>
        <div>
            <p class="auteur-profile-kicker">Auteur{{ $auteur->nationalite ? ' · '.$auteur->nationalite : '' }}</p>
            <h1>{{ $auteur->nom_complet }}</h1>
            <div class="auteur-profile-meta">
                @if($auteur->date_naissance)
                    <span><i class="fas fa-calendar-days"></i> Né(e) le {{ $auteur->date_naissance->format('d/m/Y') }}</span>
                @endif
                @if($auteur->nationalite)
                    <span><i class="fas fa-earth-europe"></i> {{ $auteur->nationalite }}</span>
                @endif
            </div>
        </div>
        <div class="auteur-profile-stats">
            <div><strong>{{ $nbLivres }}</strong><span>livre{{ $nbLivres > 1 ? 's' : '' }}</span></div>
            <div><strong>{{ $nbDisponibles }}</strong><span>disponible{{ $nbDisponibles > 1 ? 's' : '' }}</span></div>
        </div>
    </section>

    @if ($auteur->biographie)
        <section class="auteur-biography mb-5">
            <p class="section-eyebrow mb-2">Portrait</p>
            <p>{{ $auteur->biographie }}</p>
        </section>
    @endif

    <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
            <p class="section-eyebrow mb-2">Bibliographie</p>
            <h2 class="h3 fw-bold mb-0">Ses livres</h2>
        </div>
        <span class="auteurs-count">{{ $nbLivres }} ouvrage{{ $nbLivres > 1 ? 's' : '' }}</span>
    </div>
    <div class="row">
        @forelse($auteur->livres as $livre)
            <div class="col-md-6 col-lg-4 mb-4"><x-livre-card :livre="$livre" /></div>
        @empty
            <div class="col-12">
                <p class="text-muted">Aucun livre trouvé pour cet auteur.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
