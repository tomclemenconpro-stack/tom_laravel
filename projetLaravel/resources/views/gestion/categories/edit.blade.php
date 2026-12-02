@extends('layouts.app', ['title' => 'Modifier une catégorie'])

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">Modifier une catégorie</h1>
    <div class="card">
        <div class="card-body">
            <form action="{{ route('gestion.categories.update', $categorie) }}" method="POST">
                @csrf
                @method('PUT')
                @include('gestion.categories._formulaire')
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
                    <a href="{{ route('gestion.categories.index') }}" class="btn btn-secondary">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
