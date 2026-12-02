@extends('layouts.app', [
    'title' => $livre->titre,
    'breadcrumbs' => [
        ['label' => 'Catalogue', 'url' => route('livres.index')],
        ['label' => $livre->titre, 'url' => null],
    ],
])

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="book-cover book-cover-large">
                    <img src="{{ $livre->couverture ?: 'https://picsum.photos/seed/'.rawurlencode($livre->titre).'/600/900' }}"
                         alt="Affiche de {{ $livre->titre }}">
                    <div class="book-cover-overlay">
                        <div class="book-title" style="font-size: 18px;">{{ $livre->titre }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h1 class="h3 mb-0">{{ $livre->titre }}</h1>
                    @if ($livre->disponible)
                        <span class="badge bg-success fs-6">Disponible</span>
                    @else
                        <span class="badge bg-warning text-dark fs-6">Emprunté</span>
                    @endif
                </div>

                <div class="card-body">
                    <dl class="row">
                        <dt class="col-sm-3"><i class="fas fa-user"></i> Auteur</dt>
                        <dd class="col-sm-9">
                            @if ($livre->auteur)
                                <a href="{{ route('auteurs.show', $livre->auteur) }}">{{ $livre->auteur->nom_complet }}</a>
                            @else
                                Non renseigné
                            @endif
                        </dd>

                        <dt class="col-sm-3"><i class="fas fa-building"></i> Éditeur</dt>
                        <dd class="col-sm-9">
                            @if ($livre->editeur)
                                <a href="{{ route('editeurs.show', $livre->editeur) }}">{{ $livre->editeur->nom }}</a>
                            @else
                                Non renseigné
                            @endif
                        </dd>

                        <dt class="col-sm-3"><i class="fas fa-tag"></i> Catégorie</dt>
                        <dd class="col-sm-9">{{ $livre->categorie->nom ?? 'Non classé' }}</dd>

                        <dt class="col-sm-3"><i class="fas fa-calendar"></i> Année</dt>
                        <dd class="col-sm-9">{{ $livre->annee }}</dd>

                        <dt class="col-sm-3"><i class="fas fa-file-alt"></i> Pages</dt>
                        <dd class="col-sm-9">{{ $livre->nb_pages }}</dd>

                        <dt class="col-sm-3"><i class="fas fa-barcode"></i> ISBN</dt>
                        <dd class="col-sm-9"><code>{{ $livre->isbn }}</code></dd>
                    </dl>

                    <h2 class="h5">Résumé</h2>
                    <p>{{ $livre->resume }}</p>

                    @if ($livre->disponible)
                        @auth
                            <form action="{{ route('livres.emprunter', $livre) }}" method="POST" class="mt-4">
                                @csrf
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-bookmark me-2"></i>Emprunter ce livre
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-outline-primary mt-4">
                                Connectez-vous pour emprunter
                            </a>
                        @endauth
                    @else
                        <p class="text-muted mt-4 mb-0">
                            <i class="fas fa-circle-info me-1"></i>Ce livre n’est pas disponible actuellement.
                        </p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @if ($livresAssocies->isNotEmpty())
        <h2 class="h4 mt-5">Dans la même catégorie</h2>
        <div class="row">
            @foreach ($livresAssocies as $autre)
                <div class="col-md-4 mb-3"><x-livre-card :livre="$autre" /></div>
            @endforeach
        </div>
    @endif
</div>
@endsection
