@extends('layouts.app', [
    'title' => 'Mes emprunts',
    'breadcrumbs' => [['label' => 'Mes emprunts', 'url' => null]],
])

@section('content')
<div class="container">
    <div class="mb-4">
        <p class="section-eyebrow mb-2">Votre espace adhérent</p>
        <h1 class="mb-1">Mes emprunts</h1>
        <p class="text-muted mb-0">Retrouvez les livres réservés et leurs dates de retour.</p>
    </div>

    <div class="row g-3">
        @forelse($emprunts as $emprunt)
            @php($enRetard = $emprunt->retour_prevu_le->lt(today()))
            <div class="col-md-6 col-lg-4">
                <article class="card h-100">
                    <div class="card-body d-flex flex-column">
                        <span class="section-eyebrow mb-2">Emprunt en cours</span>
                        <h2 class="h4">{{ $emprunt->livre->titre }}</h2>
                        <p class="text-muted mb-4">
                            À rendre le {{ $emprunt->retour_prevu_le->format('d/m/Y') }}
                        </p>
                        @if($enRetard)
                            <span class="badge text-bg-danger mt-auto align-self-start">
                                <i class="fas fa-triangle-exclamation me-1"></i>En retard
                            </span>
                        @else
                            <span class="badge text-bg-success mt-auto align-self-start">Dans les temps</span>
                        @endif
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12">
                <div class="card">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-book-open fa-2x text-primary mb-3"></i>
                        <h2 class="h4">Aucun emprunt en cours</h2>
                        <p class="text-muted">Parcourez le catalogue pour trouver votre prochaine lecture.</p>
                        <a href="{{ route('livres.index') }}" class="btn btn-primary">Explorer le catalogue</a>
                    </div>
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection
