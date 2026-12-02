@extends('layouts.app', [
    'title' => 'La médiathèque',
    'breadcrumbs' => [['label' => 'La médiathèque', 'url' => null]],
])

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="mb-4">
                <p class="section-eyebrow mb-2">Bienvenue</p>
                <h1>La médiathèque BiblioTech</h1>
                <p class="lead text-muted">
                    Un lieu de lecture, de découverte et de partage ouvert à tous.
                </p>
            </div>

            <div class="row g-4">
                <div class="col-md-6">
                    <section class="card h-100">
                        <div class="card-body p-4">
                            <div class="stat-icon mb-3"><i class="fas fa-location-dot"></i></div>
                            <h2 class="h4">Nous trouver</h2>
                            <p class="mb-0">Adresse : à compléter avec l’adresse de la médiathèque.</p>
                        </div>
                    </section>
                </div>
                <div class="col-md-6">
                    <section class="card h-100">
                        <div class="card-body p-4">
                            <div class="stat-icon mb-3"><i class="fas fa-clock"></i></div>
                            <h2 class="h4">Horaires d’ouverture</h2>
                            <ul class="list-unstyled mb-0">
                                <li class="mb-2"><strong>Mardi et jeudi</strong> · 14 h – 18 h</li>
                                <li><strong>Mercredi et samedi</strong> · 10 h – 12 h 30 et 14 h – 18 h</li>
                            </ul>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
