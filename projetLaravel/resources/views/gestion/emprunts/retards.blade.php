@extends('layouts.app', [
    'title' => 'Emprunts en retard',
    'breadcrumbs' => [['label' => 'Emprunts en retard', 'url' => null]],
])

@section('content')
<div class="container">
    <div class="mb-4">
        <p class="section-eyebrow mb-2">Suivi des retours</p>
        <h1 class="mb-1">Emprunts en retard</h1>
        <p class="text-muted mb-0">Enregistrez le retour au comptoir pour remettre le livre à disposition.</p>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Livre</th>
                        <th>Adhérent</th>
                        <th>Emprunté le</th>
                        <th>À rendre depuis</th>
                        <th class="text-end pe-4">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($emprunts as $emprunt)
                        <tr>
                            <td class="ps-4 fw-semibold">{{ $emprunt->livre->titre }}</td>
                            <td>{{ $emprunt->user->name }}</td>
                            <td>{{ $emprunt->emprunte_le->format('d/m/Y') }}</td>
                            <td>
                                <span class="badge text-bg-danger">
                                    {{ $emprunt->retour_prevu_le->format('d/m/Y') }}
                                </span>
                            </td>
                            <td class="text-end pe-4">
                                <form action="{{ route('gestion.emprunts.retour', $emprunt) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-primary">
                                        <i class="fas fa-check me-1"></i>Enregistrer le retour
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-5">
                                Aucun emprunt en retard.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
