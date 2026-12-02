@extends('layouts.app', [
    'title' => 'Éditeurs',
    'breadcrumbs' => [['label' => 'Éditeurs', 'url' => null]],
])

@section('content')
<div class="container">
    <div class="mb-4">
        <p class="section-eyebrow mb-2">Tableau de bord du catalogue</p>
        <h1 class="fw-bold mb-1">Les éditeurs</h1>
        <p class="text-muted mb-0">Répartition des livres par éditeur ; les cinq premiers sont mis en évidence.</p>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Éditeur</th>
                        <th>Ville</th>
                        <th class="text-end pe-4">Livres au catalogue</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($editeurs as $editeur)
                        <tr @if($loop->iteration <= 5) class="table-warning" @endif>
                            <td class="ps-4">
                                @if($loop->iteration <= 5)
                                    <span class="badge text-bg-warning me-2">Top {{ $loop->iteration }}</span>
                                @endif
                                <a class="fw-semibold text-decoration-none"
                                   href="{{ route('editeurs.show', $editeur) }}">
                                    {{ $editeur->nom }}
                                </a>
                            </td>
                            <td>{{ $editeur->ville ?? '—' }}</td>
                            <td class="text-end pe-4">{{ $editeur->livres_count }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted py-4">
                                Aucun éditeur n’est encore référencé.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
