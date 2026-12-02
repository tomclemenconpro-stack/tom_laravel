@extends('layouts.app', [
    'title' => 'Éditeurs',
    'breadcrumbs' => [['label' => 'Éditeurs', 'url' => null]],
])

@section('content')
@php
    $totalLivres = $editeurs->sum('livres_count');
    $topEditeurs = $editeurs->take(5);
@endphp

<div class="container editeurs-page">
    <section class="editeurs-hero mb-5">
        <div class="editeurs-hero-mark"><i class="fas fa-building"></i></div>
        <div>
            <p class="editeurs-kicker">Maisons d’édition</p>
            <h1>Les éditeurs</h1>
            <p>Explorez les maisons représentées au sein de notre catalogue.</p>
        </div>
        <div class="editeurs-hero-stat">
            <strong>{{ $editeurs->count() }}</strong>
            <span>maisons · {{ $totalLivres }} livres</span>
        </div>
    </section>

    @if($topEditeurs->isNotEmpty())
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <p class="section-eyebrow mb-2">Les plus représentés</p>
                <h2 class="h3 fw-bold mb-0">Classement du fonds</h2>
            </div>
        </div>

        @php
            $maximumLivres = max(1, (int) $topEditeurs->max('livres_count'));
        @endphp
        <div class="editeur-ranking mb-5">
            @foreach($topEditeurs as $editeur)
                <a class="editeur-ranking-row {{ $loop->first ? 'is-leading' : '' }}"
                   href="{{ route('editeurs.show', $editeur) }}">
                    <div class="editeur-ranking-position">
                        <span>{{ $loop->iteration }}</span>
                    </div>
                    <div class="editeur-ranking-main">
                        <strong>{{ $editeur->nom }}</strong>
                        <div class="editeur-ranking-bar" aria-label="{{ $editeur->livres_count }} livres">
                            <span style="width: {{ $maximumLivres ? round(($editeur->livres_count / $maximumLivres) * 100) : 0 }}%"></span>
                        </div>
                    </div>
                    <div class="editeur-ranking-count">
                        <strong>{{ $editeur->livres_count }}</strong>
                        <span>livre{{ $editeur->livres_count > 1 ? 's' : '' }}</span>
                    </div>
                    <i class="fas fa-chevron-right editeur-ranking-arrow"></i>
                </a>
            @endforeach
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 fw-bold mb-0">Toutes les maisons</h2>
        <span class="editeurs-count">{{ $editeurs->count() }} éditeur{{ $editeurs->count() > 1 ? 's' : '' }}</span>
    </div>

    <div class="editeur-directory">
        @forelse($editeurs as $editeur)
            <a class="editeur-directory-row" href="{{ route('editeurs.show', $editeur) }}">
                <div class="editeur-monogram">{{ mb_strtoupper(mb_substr($editeur->nom, 0, 1)) }}</div>
                <div class="editeur-directory-name">
                    <strong>{{ $editeur->nom }}</strong>
                    <span>{{ $editeur->ville ?: 'Ville non renseignée' }}</span>
                </div>
                <div class="editeur-directory-count">
                    <strong>{{ $editeur->livres_count }}</strong>
                    <span>livre{{ $editeur->livres_count > 1 ? 's' : '' }}</span>
                </div>
                <i class="fas fa-chevron-right"></i>
            </a>
        @empty
            <div class="editeurs-empty">Aucun éditeur n’est encore référencé.</div>
        @endforelse
    </div>
</div>
@endsection
