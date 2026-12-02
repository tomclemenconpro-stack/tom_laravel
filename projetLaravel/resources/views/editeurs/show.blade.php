@extends('layouts.app', [
    'title' => $editeur->nom,
    'breadcrumbs' => [
        ['label' => 'Éditeurs', 'url' => route('editeurs.index')],
        ['label' => $editeur->nom, 'url' => null],
    ],
])

@section('content')
@php
    $nbLivres = $editeur->livres->count();
    $nbDisponibles = $editeur->livres->where('disponible', true)->count();
@endphp

<div class="container editeur-profile-page">
    <section class="editeur-profile-hero mb-5">
        <div class="editeur-profile-mark">{{ mb_strtoupper(mb_substr($editeur->nom, 0, 1)) }}</div>
        <div>
            <p class="editeur-profile-kicker">Maison d’édition</p>
            <h1>{{ $editeur->nom }}</h1>
            <div class="editeur-profile-meta">
                @if($editeur->ville)
                    <span><i class="fas fa-location-dot"></i>{{ $editeur->ville }}</span>
                @endif
                @if($editeur->site_web)
                    <a href="{{ $editeur->site_web }}" target="_blank" rel="noopener noreferrer">
                        Site officiel <i class="fas fa-arrow-up-right-from-square"></i>
                    </a>
                @endif
            </div>
        </div>
        <div class="editeur-profile-stats">
            <div><strong>{{ $nbLivres }}</strong><span>livre{{ $nbLivres > 1 ? 's' : '' }}</span></div>
            <div><strong>{{ $nbDisponibles }}</strong><span>disponible{{ $nbDisponibles > 1 ? 's' : '' }}</span></div>
        </div>
    </section>

    <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
            <p class="section-eyebrow mb-2">La collection</p>
            <h2 class="h3 fw-bold mb-0">Livres de cet éditeur</h2>
        </div>
        <span class="editeurs-count">{{ $nbLivres }} ouvrage{{ $nbLivres > 1 ? 's' : '' }}</span>
    </div>
    <div class="row g-4">
        @forelse($editeur->livres as $livre)
            <div class="col-md-6 col-lg-4"><x-livre-card :livre="$livre" /></div>
        @empty
            <div class="col-12">
                <p class="text-muted">Aucun livre n’est actuellement associé à cet éditeur.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
