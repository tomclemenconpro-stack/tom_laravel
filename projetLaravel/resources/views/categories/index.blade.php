@extends('layouts.app', [
    'title' => 'Catégories',
    'breadcrumbs' => [['label' => 'Catégories', 'url' => null]],
])

@section('content')
<div class="container">
    <div class="mb-4">
        <p class="section-eyebrow mb-2">Explorer le fonds</p>
        <h1 class="fw-bold mb-1">Nos univers littéraires</h1>
        <p class="text-muted mb-0">Parcourez les collections et découvrez les ouvrages disponibles.</p>
    </div>

    <div class="row category-index">
        @forelse($categories as $categorie)
            <div class="col-md-6 col-lg-3 mb-4">
                <a class="category-card" href="{{ route('categories.show', $categorie->slug) }}"
                   style="--category-color: {{ $categorie->couleur }}">
                    <div class="category-card-pattern"></div>
                    <div class="category-card-icon"><i class="{{ $categorie->icone }}"></i></div>
                    <div class="category-card-body">
                        <h2>{{ $categorie->nom }}</h2>
                        <p>{{ $categorie->description }}</p>
                        <div class="category-card-meta">
                            <span>{{ $categorie->livres_count }} livre{{ $categorie->livres_count > 1 ? 's' : '' }}</span>
                            <span>{{ $categorie->livres_disponibles_count }} disponible{{ $categorie->livres_disponibles_count > 1 ? 's' : '' }}</span>
                        </div>
                    </div>
                </a>
            </div>
        @empty
            <div class="col-12"><p class="text-muted">Aucune catégorie disponible.</p></div>
        @endforelse
    </div>
</div>
@endsection
