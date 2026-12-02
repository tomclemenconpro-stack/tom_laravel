@extends('layouts.app', ['title' => 'Connexion'])

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-5">
            <div class="text-center mb-4">
                <span class="section-eyebrow">Ravi de vous revoir</span>
                <h1 class="mt-2">Connexion</h1>
                <p class="text-muted">Connectez-vous pour accéder à votre espace BiblioTech.</p>
            </div>

            <div class="card">
                <div class="card-body p-4 p-md-5">
                    <form action="{{ route('login.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label">Adresse e-mail</label>
                            <input id="email" type="email" name="email" value="{{ old('email') }}"
                                   class="form-control @error('email') is-invalid @enderror"
                                   autocomplete="email" required autofocus>
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label">Mot de passe</label>
                            <input id="password" type="password" name="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   autocomplete="current-password" required>
                            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg w-100">
                            <i class="fas fa-right-to-bracket me-2"></i>Se connecter
                        </button>
                    </form>

                    <p class="text-center text-muted mb-0 mt-4">
                        Pas encore de compte ?
                        <a href="{{ route('register') }}">Inscrivez-vous</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
