@extends('layouts.app', [
    'title' => $categorie->nom,
    'breadcrumbs' => [
        ['label' => 'Catégories', 'url' => route('categories.index')],
        ['label' => $categorie->nom, 'url' => null],
    ],
])

@section('content')
@php
    $nbLivres = $livres->count();
    $nbDisponibles = $livres->where('disponible', true)->count();
@endphp

<section class="category-hero mb-5" style="--category-color: {{ $categorie->couleur }}">
    <div class="category-hero-pattern"></div>
    <div class="category-hero-content">
        <div class="category-icon"><i class="{{ $categorie->icone }}"></i></div>
        <div>
            <p class="category-kicker">Collection thématique</p>
            <h1>{{ $categorie->nom }}</h1>
            <p class="category-description">
                {{ $categorie->description ?: 'Découvrez les ouvrages de cette collection.' }}
            </p>
        </div>
        <div class="category-stats">
            <div><strong>{{ $nbLivres }}</strong><span>Livre{{ $nbLivres > 1 ? 's' : '' }}</span></div>
            <div><strong>{{ $nbDisponibles }}</strong><span>Disponible{{ $nbDisponibles > 1 ? 's' : '' }}</span></div>
        </div>
    </div>
</section>

<div class="container">
    <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
            <p class="section-eyebrow mb-2">Notre sélection</p>
            <h2 class="h3 fw-bold mb-0">Les livres {{ strtolower($categorie->nom) }}</h2>
        </div>
        <span class="category-count">{{ $nbLivres }} ouvrage{{ $nbLivres > 1 ? 's' : '' }}</span>
    </div>

    <div class="row category-books">
        @forelse($livres as $livre)
            <div class="col-md-6 col-lg-4 mb-4"><x-livre-card :livre="$livre" /></div>
        @empty
            <div class="col-12">
                <div class="category-empty">
                    <i class="{{ $categorie->icone }}"></i>
                    <h2>Aucun livre pour le moment</h2>
                    <p class="text-muted mb-0">Cette collection sera bientôt enrichie.</p>
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection
