@extends('layouts.app', [
    'title' => $auteur->nom_complet,
    'breadcrumbs' => [
        ['label' => 'Auteurs', 'url' => null],
        ['label' => $auteur->nom_complet, 'url' => null],
    ],
])

@section('content')
<div class="container">
    <h1 class="fw-bold mb-4">{{ $auteur->nom_complet }}</h1>

    @if ($auteur->biographie)
        <p>{{ $auteur->biographie }}</p>
    @endif

    <h2 class="h4 mb-3">Ses livres</h2>
    <div class="row">
        @forelse($auteur->livres as $livre)
            <div class="col-md-6 col-lg-4 mb-4"><x-livre-card :livre="$livre" /></div>
        @empty
            <div class="col-12">
                <p class="text-muted">Aucun livre trouvé pour cet auteur.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
