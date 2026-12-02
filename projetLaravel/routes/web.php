<?php

use App\Http\Controllers\AccueilController;
use App\Http\Controllers\AuteurController;
use App\Http\Controllers\Auth\ConnexionController;
use App\Http\Controllers\Auth\InscriptionController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\EditeurController;
use App\Http\Controllers\EmpruntController;
use App\Http\Controllers\Gestion\AuteurController as GestionAuteurController;
use App\Http\Controllers\Gestion\CategorieController as GestionCategorieController;
use App\Http\Controllers\Gestion\EditeurController as GestionEditeurController;
use App\Http\Controllers\Gestion\EmpruntController as GestionEmpruntController;
use App\Http\Controllers\Gestion\LivreController as GestionLivreController;
use App\Http\Controllers\LivreController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes web de BiblioTech
|--------------------------------------------------------------------------
| Chaque ligne associe une URL (et un verbe HTTP) à une action.
| ->name('…') donne un nom à la route : dans les vues on écrit
| route('livres.index') plutôt que '/livres' — si l'URL change, rien ne casse.
*/

// Accueil
Route::get('/', [AccueilController::class, 'index'])->name('home');

// Page statique : pas besoin de contrôleur
Route::view('/about', 'about')->name('about');
Route::get('/contact', [ContactController::class, 'create'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

Route::middleware('guest')->group(function () {
    Route::get('/connexion', [ConnexionController::class, 'create'])->name('login');
    Route::post('/connexion', [ConnexionController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.store');
    Route::get('/inscription', [InscriptionController::class, 'create'])->name('register');
    Route::post('/inscription', [InscriptionController::class, 'store'])->name('register.store');
});
Route::post('/deconnexion', [ConnexionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');
Route::middleware('auth')->group(function () {
    Route::post('/livres/{livre}/emprunter', [EmpruntController::class, 'store'])->name('livres.emprunter');
    Route::get('/mes-emprunts', [EmpruntController::class, 'mes'])->name('emprunts.mes');
});

// Catalogue public
Route::get('/livres', [LivreController::class, 'index'])->name('livres.index');
Route::get('/nouveautes', [LivreController::class, 'nouveautes'])->name('nouveautes');
Route::get('/livre/{id}', [LivreController::class, 'show'])->whereNumber('id')->name('livres.show');
Route::get('/recherche', [LivreController::class, 'search'])->name('livres.search');
Route::get('/categories', [CategorieController::class, 'index'])->name('categories.index');
Route::get('/categories/{slug}', [CategorieController::class, 'show'])->name('categories.show');
Route::get('/editeurs', [EditeurController::class, 'index'])->name('editeurs.index');
Route::get('/editeurs/{editeur}', [EditeurController::class, 'show'])->name('editeurs.show');
Route::get('/auteurs', [AuteurController::class, 'index'])->name('auteurs.index');
Route::get('/auteurs/{auteur}', [AuteurController::class, 'show'])->name('auteurs.show');

Route::prefix('gestion')->name('gestion.')
    ->middleware(['auth', 'role:bibliothecaire,admin'])
    ->group(function () {
        Route::resource('livres', GestionLivreController::class);
        Route::resource('categories', GestionCategorieController::class)
            ->except('show')
            ->parameters(['categories' => 'categorie']);
        Route::resource('editeurs', GestionEditeurController::class)->except('show');
        Route::resource('auteurs', GestionAuteurController::class);
        Route::get('emprunts/retards', [GestionEmpruntController::class, 'retards'])
            ->name('emprunts.retards');
        Route::post('emprunts/{emprunt}/retour', [GestionEmpruntController::class, 'retour'])
            ->name('emprunts.retour');
    });

// Démonstration : paramètre optionnel dans l'URL (séance 1)
Route::get('/demo/hello/{nom?}', function (string $nom = 'Étudiant') {
    return view('demo.hello', ['nom' => $nom]);
})->name('demo.hello');
