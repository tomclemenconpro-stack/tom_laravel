@extends('layouts.app', ['title' => 'Contact'])

@section('content')
<div class="container contact-page">
    <section class="contact-hero mb-5">
        <div class="contact-hero-icon"><i class="fas fa-envelope"></i></div>
        <div>
            <p class="contact-kicker">Besoin d’aide ?</p>
            <h1>Nous contacter</h1>
            <p>Une question sur un livre, un emprunt ou les horaires ? Écrivez-nous.</p>
        </div>
    </section>

    <div class="row g-4">
        <div class="col-lg-4">
            <aside class="contact-details">
                <section>
                    <div class="contact-detail-icon"><i class="fas fa-clock"></i></div>
                    <div>
                        <h2>Horaires d’accueil</h2>
                        <dl>
                            <div><dt>Mardi · Jeudi</dt><dd>14 h – 18 h</dd></div>
                            <div><dt>Mercredi · Samedi</dt><dd>10 h – 12 h 30<br>14 h – 18 h</dd></div>
                        </dl>
                    </div>
                </section>

                <section>
                    <div class="contact-detail-icon"><i class="fas fa-location-dot"></i></div>
                    <div>
                        <h2>Se rendre à la médiathèque</h2>
                        <p>Accueil sur place pendant les heures d’ouverture.</p>
                        <a href="{{ route('about') }}">Découvrir BiblioTech <i class="fas fa-arrow-right"></i></a>
                    </div>
                </section>

                <section>
                    <div class="contact-detail-icon"><i class="fas fa-book-open"></i></div>
                    <div>
                        <h2>Une question de catalogue</h2>
                        <p>Recherchez un titre ou consultez directement les fiches disponibles.</p>
                        <a href="{{ route('livres.search') }}">Rechercher un livre <i class="fas fa-arrow-right"></i></a>
                    </div>
                </section>
            </aside>
        </div>

        <div class="col-lg-8">
            <section class="contact-form-card">
                <div class="contact-form-heading">
                    <p class="section-eyebrow mb-2">Formulaire de demande</p>
                    <h2>Écrire à la médiathèque</h2>
                    <p>Les champs marqués d’une * sont obligatoires.</p>
                </div>

                <form action="{{ route('contact.store') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="nom" class="form-label">Nom *</label>
                            <input type="text" id="nom" name="nom" value="{{ old('nom') }}"
                                   class="form-control @error('nom') is-invalid @enderror" required>
                            @error('nom') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label">Adresse e-mail *</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}"
                                   class="form-control @error('email') is-invalid @enderror" required>
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label for="sujet" class="form-label">Sujet *</label>
                            <input type="text" id="sujet" name="sujet" value="{{ old('sujet') }}"
                                   class="form-control @error('sujet') is-invalid @enderror" required>
                            @error('sujet') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label for="message" class="form-label">Votre message *</label>
                            <textarea id="message" name="message" rows="7"
                                      class="form-control @error('message') is-invalid @enderror" required>{{ old('message') }}</textarea>
                            @error('message') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary contact-submit">
                                Envoyer la demande <i class="fas fa-arrow-right"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </section>
        </div>
    </div>
</div>
@endsection
