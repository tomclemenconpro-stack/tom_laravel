@extends('layouts.app', ['title' => 'Ajouter un auteur'])

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">Ajouter un auteur</h1>
    <div class="card">
        <div class="card-body">
            <form action="{{ route('gestion.auteurs.store') }}" method="POST">
                @csrf
                @include('gestion.auteurs._formulaire')
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                    <a href="{{ route('gestion.auteurs.index') }}" class="btn btn-secondary">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
