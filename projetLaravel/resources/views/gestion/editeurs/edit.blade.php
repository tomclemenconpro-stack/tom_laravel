@extends('layouts.app', [
    'title' => 'Modifier un éditeur',
    'breadcrumbs' => [
        ['label' => 'Gestion des éditeurs', 'url' => route('gestion.editeurs.index')],
        ['label' => $editeur->nom, 'url' => null],
    ],
])

@section('content')
<div class="container">
    <h1 class="mb-4">Modifier {{ $editeur->nom }}</h1>
    <form action="{{ route('gestion.editeurs.update', $editeur) }}" method="POST" class="card card-body">
        @csrf
        @method('PUT')
        @include('gestion.editeurs._formulaire')
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Enregistrer</button>
            <a href="{{ route('gestion.editeurs.index') }}" class="btn btn-outline-secondary">Annuler</a>
        </div>
    </form>
</div>
@endsection
