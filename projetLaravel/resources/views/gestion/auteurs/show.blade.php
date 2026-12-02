@extends('layouts.app', [
    'title' => $auteur->nom_complet,
    'breadcrumbs' => [
        ['label' => 'Gestion des auteurs', 'url' => route('gestion.auteurs.index')],
        ['label' => $auteur->nom_complet, 'url' => null],
    ],
])

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>{{ $auteur->nom_complet }}</h1>
        <a href="{{ route('gestion.auteurs.edit', $auteur) }}" class="btn btn-primary">Modifier</a>
    </div>

    <dl class="row">
        <dt class="col-sm-3">Nationalité</dt><dd class="col-sm-9">{{ $auteur->nationalite ?? '—' }}</dd>
        <dt class="col-sm-3">Date de naissance</dt><dd class="col-sm-9">{{ $auteur->date_naissance?->format('d/m/Y') ?? '—' }}</dd>
    </dl>

    @if($auteur->biographie)<p>{{ $auteur->biographie }}</p>@endif

    <h2 class="h4 mt-4">Ses livres</h2>
    <ul class="list-group">
        @forelse($auteur->livres as $livre)
            <li class="list-group-item">
                <a href="{{ route('livres.show', $livre->id) }}">{{ $livre->titre }}</a>
            </li>
        @empty
            <li class="list-group-item text-muted">Aucun livre au catalogue.</li>
        @endforelse
    </ul>
</div>
@endsection
