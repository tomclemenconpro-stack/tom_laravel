@extends('layouts.app', ['title' => 'Ajouter une catégorie'])

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">Ajouter une catégorie</h1>
    <div class="card">
        <div class="card-body">
            <form action="{{ route('gestion.categories.store') }}" method="POST">
                @csrf
                @include('gestion.categories._formulaire')
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                    <a href="{{ route('gestion.categories.index') }}" class="btn btn-secondary">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
