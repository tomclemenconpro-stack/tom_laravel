@extends('layouts.app', [
    'title' => 'Catalogue',
    'breadcrumbs' => [['label' => 'Catalogue', 'url' => null]],
])

@section('content')
<div class="container catalogue-page">
    <section class="catalogue-header mb-4">
        <div>
            <p class="section-eyebrow mb-2">Explorez le fonds</p>
            <h1>Catalogue</h1>
        </div>
        <form action="{{ route('livres.search') }}" method="GET" class="catalogue-search" role="search">
            <i class="fas fa-magnifying-glass"></i>
            <input type="search" name="q" placeholder="Titre, auteur, éditeur…" aria-label="Rechercher dans le catalogue">
            <button type="submit" aria-label="Lancer la recherche"><i class="fas fa-arrow-right"></i></button>
        </form>
    </section>

    <div class="catalogue-metrics mb-4">
        <div><strong>{{ $stats['totalLivres'] }}</strong><span>ouvrages</span></div>
        <div><strong>{{ $stats['livresDisponibles'] }}</strong><span>disponibles</span></div>
        <div><strong>{{ $stats['totalCategories'] }}</strong><span>univers</span></div>
    </div>

    <div class="catalogue-filters mb-4" aria-label="Filtrer par catégorie">
        <button type="button" class="catalogue-filter active" data-category="all">Tous les livres</button>
        @foreach($categories as $categorie)
            <button type="button" class="catalogue-filter" data-category="{{ $categorie->slug }}"
                    style="--filter-color: {{ $categorie->couleur }}">
                {{ $categorie->nom }}
            </button>
        @endforeach
    </div>

    <div class="row catalogue-grid">
        @forelse($livres as $livre)
            <div class="col-md-6 col-lg-4 mb-4 catalogue-item" data-category="{{ $livre->categorie?->slug }}">
                <x-livre-card :livre="$livre" />
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info text-center">Aucun livre pour le moment.</div>
            </div>
        @endforelse
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('.catalogue-filter').forEach((bouton) => {
        bouton.addEventListener('click', () => {
            const categorie = bouton.dataset.category;

            document.querySelectorAll('.catalogue-filter').forEach((autre) => autre.classList.remove('active'));
            bouton.classList.add('active');

            document.querySelectorAll('.catalogue-item').forEach((item) => {
                item.classList.toggle(
                    'hidden-item',
                    categorie !== 'all' && item.dataset.category !== categorie,
                );
            });
        });
    });
</script>
@endpush
