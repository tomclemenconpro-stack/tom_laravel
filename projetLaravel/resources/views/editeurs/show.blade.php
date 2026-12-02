@extends('layouts.app', [
    'title' => $editeur->nom,
    'breadcrumbs' => [
        ['label' => 'Éditeurs', 'url' => route('editeurs.index')],
        ['label' => $editeur->nom, 'url' => null],
    ],
])

@section('content')
<div class="container">
    <div class="card mb-4">
        <div class="card-body p-4">
            <p class="section-eyebrow mb-2">Éditeur</p>
            <h1 class="fw-bold">{{ $editeur->nom }}</h1>
            @if($editeur->ville)
                <p class="text-muted mb-2"><i class="fas fa-location-dot me-2"></i>{{ $editeur->ville }}</p>
            @endif
            @if($editeur->site_web)
                <a href="{{ $editeur->site_web }}" target="_blank" rel="noopener noreferrer">
                    Visiter le site de l’éditeur <i class="fas fa-arrow-up-right-from-square ms-1"></i>
                </a>
            @endif
        </div>
    </div>

    <h2 class="h4 mb-3">Livres de cet éditeur</h2>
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
