@extends('layouts.app', [
    'title' => 'Gestion des auteurs',
    'breadcrumbs' => [['label' => 'Gestion des auteurs', 'url' => null]],
])

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Gestion des auteurs</h1>
        <a href="{{ route('gestion.auteurs.create') }}" class="btn btn-primary">Ajouter un auteur</a>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr><th>Auteur</th><th>Nationalité</th><th>Livres</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse($auteurs as $auteur)
                    <tr>
                        <td>
                            <a href="{{ route('gestion.auteurs.show', $auteur) }}">{{ $auteur->nom_complet }}</a>
                        </td>
                        <td>{{ $auteur->nationalite ?? '—' }}</td>
                        <td>{{ $auteur->livres_count }}</td>
                        <td class="text-nowrap">
                            <a href="{{ route('gestion.auteurs.edit', $auteur) }}" class="btn btn-sm btn-outline-primary">Modifier</a>
                            <form action="{{ route('gestion.auteurs.destroy', $auteur) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Supprimer cet auteur ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted">Aucun auteur à afficher.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $auteurs->links() }}

    <div class="mt-4">
        <h2 class="h4">Auteurs sans livre au catalogue</h2>
        @forelse($auteursSansLivres as $auteur)
            <a href="{{ route('gestion.auteurs.show', $auteur) }}" class="badge text-bg-secondary me-1 mb-1">
                {{ $auteur->nom_complet }}
            </a>
        @empty
            <p class="text-muted">Tous les auteurs ont au moins un livre.</p>
        @endforelse
    </div>
</div>
@endsection
