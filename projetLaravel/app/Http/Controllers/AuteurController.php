<?php

namespace App\Http\Controllers;

use App\Models\Auteur;
use Illuminate\View\View;

class AuteurController extends Controller
{
    public function index(): View
    {
        $auteurs = Auteur::withCount('livres')
            ->orderBy('nom')
            ->orderBy('prenom')
            ->paginate(20);

        return view('auteurs.index', ['auteurs' => $auteurs]);
    }

    public function show(Auteur $auteur): View
    {
        $auteur->load(['livres' => fn ($query) => $query->with('categorie')->orderBy('titre')]);

        return view('auteurs.show', ['auteur' => $auteur]);
    }
}
