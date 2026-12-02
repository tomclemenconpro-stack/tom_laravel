@extends('layouts.app', [
    'title' => 'Auteurs',
    'breadcrumbs' => [['label' => 'Auteurs', 'url' => null]],
])

@section('content')
<div class="container">
    <h1 class="fw-bold mb-4">Les auteurs</h1>
    <div class="row">
        @forelse($auteurs as $auteur)
            <div class="col-md-6 col-lg-4 mb-3">
                <a class="text-decoration-none" href="{{ route('auteurs.show', $auteur) }}">
                    <div class="border rounded p-3 h-100">
                        <strong>{{ $auteur->nom_complet }}</strong>
                        <div class="text-muted small">{{ $auteur->livres_count }} livre(s)</div>
                    </div>
                </a>
            </div>
        @empty
            <p class="text-muted">Aucun auteur enregistré.</p>
        @endforelse
    </div>
    {{ $auteurs->links() }}
</div>
@endsection
