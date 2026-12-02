@extends('layouts.app', ['title' => 'Inscription'])

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-5">
            <div class="text-center mb-4">
                <span class="section-eyebrow">Rejoignez la médiathèque</span>
                <h1 class="mt-2">Créer un compte</h1>
                <p class="text-muted">Inscrivez-vous pour profiter de votre espace adhérent.</p>
            </div>

            <div class="card">
                <div class="card-body p-4 p-md-5">
                    <form action="{{ route('register.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label">Nom complet</label>
                            <input id="name" type="text" name="name" value="{{ old('name') }}"
                                   class="form-control @error('name') is-invalid @enderror"
                                   autocomplete="name" required autofocus>
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Adresse e-mail</label>
                            <input id="email" type="email" name="email" value="{{ old('email') }}"
                                   class="form-control @error('email') is-invalid @enderror"
                                   autocomplete="email" required>
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Mot de passe</label>
                            <input id="password" type="password" name="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   autocomplete="new-password" required>
                            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label">Confirmer le mot de passe</label>
                            <input id="password_confirmation" type="password" name="password_confirmation"
                                   class="form-control" autocomplete="new-password" required>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg w-100">
                            Créer mon compte <i class="fas fa-arrow-right ms-2"></i>
                        </button>
                    </form>

                    <p class="text-center text-muted mb-0 mt-4">
                        Vous avez déjà un compte ?
                        <a href="{{ route('login') }}">Connectez-vous</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
