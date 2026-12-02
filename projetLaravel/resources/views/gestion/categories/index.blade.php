@extends('layouts.app', [
    'title' => 'Gestion des catégories',
    'breadcrumbs' => [['label' => 'Gestion des catégories', 'url' => null]],
])

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Gestion des catégories</h1>
        <a href="{{ route('gestion.categories.create') }}" class="btn btn-primary">Ajouter une catégorie</a>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Slug</th>
                    <th>Couleur</th>
                    <th>Livres</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $categorie)
                    <tr>
                        <td>{{ $categorie->nom }}</td>
                        <td>{{ $categorie->slug }}</td>
                        <td>
                            <span class="badge" style="background-color: {{ $categorie->couleur }}">
                                {{ $categorie->couleur }}
                            </span>
                        </td>
                        <td>{{ $categorie->livres_count }}</td>
                        <td class="text-nowrap">
                            <a href="{{ route('gestion.categories.edit', $categorie) }}"
                               class="btn btn-sm btn-outline-primary">Modifier</a>
                            <form action="{{ route('gestion.categories.destroy', $categorie) }}" method="POST"
                                  class="d-inline" onsubmit="return confirm('Supprimer cette catégorie ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">Aucune catégorie à afficher.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
