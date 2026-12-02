@extends('layouts.app', [
    'title' => 'Ajouter un éditeur',
    'breadcrumbs' => [
        ['label' => 'Gestion des éditeurs', 'url' => route('gestion.editeurs.index')],
        ['label' => 'Ajouter', 'url' => null],
    ],
])

@section('content')
<div class="container">
    <h1 class="mb-4">Ajouter un éditeur</h1>
    <form action="{{ route('gestion.editeurs.store') }}" method="POST" class="card card-body">
        @csrf
        @include('gestion.editeurs._formulaire')
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Créer l’éditeur</button>
            <a href="{{ route('gestion.editeurs.index') }}" class="btn btn-outline-secondary">Annuler</a>
        </div>
    </form>
</div>
@endsection
