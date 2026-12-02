@extends('layouts.app', [
    'title' => 'Gestion des livres',
    'breadcrumbs' => [['label' => 'Gestion des livres', 'url' => null]],
])

@section('content')
<div class="container mt-4">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1>Gestion des livres</h1>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('gestion.categories.index') }}" class="btn btn-outline-secondary">
                Gérer les catégories
            </a>
            <a href="{{ route('gestion.editeurs.index') }}" class="btn btn-outline-secondary">
                Gérer les éditeurs
            </a>
            <a href="{{ route('gestion.livres.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Ajouter un livre
            </a>
        </div>
    </div>

    <form method="GET" action="{{ route('gestion.livres.index') }}" class="row g-2 mb-4">
        <div class="col-md-6">
            <label for="q" class="visually-hidden">Titre, auteur ou éditeur</label>
            <input id="q" type="search" name="q" value="{{ request('q') }}"
                   class="form-control" placeholder="Rechercher par titre, auteur ou éditeur…">
        </div>
        <div class="col-md-4">
            <label for="categorie" class="visually-hidden">Catégorie</label>
            <select id="categorie" name="categorie" class="form-select">
                <option value="">Toutes les catégories</option>
                @foreach($categories as $categorie)
                    <option value="{{ $categorie->id }}" @selected(request('categorie') == $categorie->id)>
                        {{ $categorie->nom }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-outline-primary">Filtrer</button>
            <a href="{{ route('gestion.livres.index') }}" class="btn btn-outline-secondary">Effacer</a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>Titre</th>
                    <th>Auteur</th>
                    <th>Éditeur</th>
                    <th>Catégorie</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($livres as $livre)
                    <tr>
                        <td><a href="{{ route('gestion.livres.show', $livre) }}">{{ $livre->titre }}</a></td>
                        <td>{{ $livre->auteur?->nom_complet ?? 'Non renseigné' }}</td>
                        <td>{{ $livre->editeur?->nom ?? 'Non renseigné' }}</td>
                        <td>{{ $livre->categorie?->nom ?? 'Non classé' }}</td>
                        <td>{{ $livre->disponible ? 'Disponible' : 'Emprunté' }}</td>
                        <td class="text-nowrap">
                            <a href="{{ route('gestion.livres.edit', $livre) }}" class="btn btn-sm btn-outline-primary">
                                Modifier
                            </a>
                            <form action="{{ route('gestion.livres.destroy', $livre) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Retirer ce livre du catalogue ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">Aucun livre à afficher.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $livres->links() }}
</div>
@endsection
