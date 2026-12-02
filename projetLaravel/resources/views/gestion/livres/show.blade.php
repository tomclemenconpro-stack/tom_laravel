@extends('layouts.app', [
    'title' => $livre->titre,
    'breadcrumbs' => [
        ['label' => 'Gestion des livres', 'url' => route('gestion.livres.index')],
        ['label' => $livre->titre, 'url' => null],
    ],
])

@section('content')
<div class="container mt-4">
    <h1>{{ $livre->titre }}</h1>
    <dl class="row">
        <dt class="col-sm-3">Auteur</dt>
        <dd class="col-sm-9">{{ $livre->auteur?->nom_complet ?? 'Non renseigné' }}</dd>

        <dt class="col-sm-3">Éditeur</dt>
        <dd class="col-sm-9">{{ $livre->editeur?->nom ?? 'Non renseigné' }}</dd>

        <dt class="col-sm-3">Catégorie</dt>
        <dd class="col-sm-9">{{ $livre->categorie?->nom ?? 'Non classé' }}</dd>

        <dt class="col-sm-3">Année</dt>
        <dd class="col-sm-9">{{ $livre->annee }}</dd>

        <dt class="col-sm-3">Pages</dt>
        <dd class="col-sm-9">{{ $livre->nb_pages }}</dd>

        <dt class="col-sm-3">ISBN</dt>
        <dd class="col-sm-9">{{ $livre->isbn }}</dd>

        <dt class="col-sm-3">Statut</dt>
        <dd class="col-sm-9">{{ $livre->disponible ? 'Disponible' : 'Emprunté' }}</dd>

        <dt class="col-sm-3">Résumé</dt>
        <dd class="col-sm-9">{{ $livre->resume }}</dd>
    </dl>
    <a href="{{ route('gestion.livres.index') }}" class="btn btn-secondary">Retour à la liste</a>
</div>
@endsection
