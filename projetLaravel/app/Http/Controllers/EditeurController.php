<?php

namespace App\Http\Controllers;

use App\Models\Editeur;
use Illuminate\View\View;

class EditeurController extends Controller
{
    public function index(): View
    {
        $editeurs = Editeur::withCount('livres')
            ->orderByDesc('livres_count')
            ->orderBy('nom')
            ->get();

        return view('editeurs.index', ['editeurs' => $editeurs]);
    }

    public function show(Editeur $editeur): View
    {
        $editeur->load(['livres' => fn ($query) => $query
            ->with(['auteur', 'categorie'])
            ->orderBy('titre')]);

        return view('editeurs.show', ['editeur' => $editeur]);
    }
}
