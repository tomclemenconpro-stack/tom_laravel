@extends('layouts.app', [
    'title' => 'Catégories',
    'breadcrumbs' => [['label' => 'Catégories', 'url' => null]],
])

@section('content')
<div class="container">
    <div class="mb-4">
        <p class="section-eyebrow mb-2">Tableau de bord du fonds</p>
        <h1 class="fw-bold mb-1">Le fonds par catégorie</h1>
        <p class="text-muted mb-0">Volumes totaux et livres disponibles, du fonds le plus fourni au moins fourni.</p>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Catégorie</th>
                        <th class="text-end">Livres au total</th>
                        <th class="text-end pe-4">Disponibles</th>
                    </tr>
                </thead>
                <tbody>
        @forelse($categories as $categorie)
                    <tr>
                        <td class="ps-4">
                            <a class="fw-semibold text-decoration-none"
                               href="{{ route('categories.show', $categorie->slug) }}">
                                {{ $categorie->nom }}
                            </a>
                        </td>
                        <td class="text-end">{{ $categorie->livres_count }}</td>
                        <td class="text-end pe-4">
                            <span class="badge text-bg-success">{{ $categorie->livres_disponibles_count }}</span>
                        </td>
                    </tr>
        @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted py-4">Aucune catégorie disponible.</td>
                    </tr>
        @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
