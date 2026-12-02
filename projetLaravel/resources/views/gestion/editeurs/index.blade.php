@extends('layouts.app', [
    'title' => 'Gestion des éditeurs',
    'breadcrumbs' => [['label' => 'Gestion des éditeurs', 'url' => null]],
])

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Gestion des éditeurs</h1>
        <a href="{{ route('gestion.editeurs.create') }}" class="btn btn-primary">Ajouter un éditeur</a>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Ville</th>
                    <th>Site web</th>
                    <th>Livres</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($editeurs as $editeur)
                    <tr>
                        <td>{{ $editeur->nom }}</td>
                        <td>{{ $editeur->ville ?? '—' }}</td>
                        <td>
                            @if($editeur->site_web)
                                <a href="{{ $editeur->site_web }}" target="_blank" rel="noopener noreferrer">
                                    {{ $editeur->site_web }}
                                </a>
                            @else
                                —
                            @endif
                        </td>
                        <td>{{ $editeur->livres_count }}</td>
                        <td class="text-nowrap">
                            <a href="{{ route('gestion.editeurs.edit', $editeur) }}"
                               class="btn btn-sm btn-outline-primary">Modifier</a>
                            <form action="{{ route('gestion.editeurs.destroy', $editeur) }}" method="POST"
                                  class="d-inline" onsubmit="return confirm('Supprimer cet éditeur ? Ses livres seront conservés.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">Aucun éditeur à afficher.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
