@extends('layouts.app', ['title' => 'Page introuvable'])

@section('content')
<div class="container text-center">
    <h1 class="fw-bold">Page introuvable</h1>
    <p class="text-muted">La page demandée n'existe pas ou a été déplacée.</p>
    <a href="{{ route('livres.index') }}" class="btn btn-primary">Retour au catalogue</a>
</div>
@endsection
