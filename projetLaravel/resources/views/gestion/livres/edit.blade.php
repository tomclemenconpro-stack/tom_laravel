@extends('layouts.app', ['title' => 'Modifier un livre'])

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">Modifier un livre</h1>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('gestion.livres.update', $livre) }}" method="POST">
                @csrf
                @method('PUT')
                @include('gestion.livres._formulaire')

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
                    <a href="{{ route('gestion.livres.index') }}" class="btn btn-secondary">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
