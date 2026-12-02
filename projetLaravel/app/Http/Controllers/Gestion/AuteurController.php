<?php

namespace App\Http\Controllers\Gestion;

use App\Http\Controllers\Controller;
use App\Http\Requests\AuteurRequest;
use App\Models\Auteur;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AuteurController extends Controller
{
    public function index(): View
    {
        $auteurs = Auteur::withCount('livres')
            ->orderBy('nom')
            ->orderBy('prenom')
            ->paginate(20);

        $auteursSansLivres = Auteur::doesntHave('livres')
            ->orderBy('nom')
            ->orderBy('prenom')
            ->get();

        return view('gestion.auteurs.index', [
            'auteurs' => $auteurs,
            'auteursSansLivres' => $auteursSansLivres,
        ]);
    }

    public function create(): View
    {
        return view('gestion.auteurs.create', ['auteur' => new Auteur]);
    }

    public function store(AuteurRequest $request): RedirectResponse
    {
        $auteur = Auteur::create($request->validated());

        return redirect()->route('gestion.auteurs.index')
            ->with('success', "L'auteur « {$auteur->nom_complet} » a été ajouté.");
    }

    public function show(Auteur $auteur): View
    {
        $auteur->load(['livres' => fn ($query) => $query
            ->with(['categorie', 'editeur'])
            ->orderBy('titre')]);

        return view('gestion.auteurs.show', ['auteur' => $auteur]);
    }

    public function edit(Auteur $auteur): View
    {
        return view('gestion.auteurs.edit', ['auteur' => $auteur]);
    }

    public function update(AuteurRequest $request, Auteur $auteur): RedirectResponse
    {
        $auteur->update($request->validated());

        return redirect()->route('gestion.auteurs.index')
            ->with('success', "L'auteur « {$auteur->nom_complet} » a été modifié.");
    }

    public function destroy(Auteur $auteur): RedirectResponse
    {
        if ($auteur->livres()->exists()) {
            return redirect()->route('gestion.auteurs.index')
                ->with('error', "L'auteur « {$auteur->nom_complet} » contient encore des livres.");
        }

        $nom = $auteur->nom_complet;
        $auteur->delete();

        return redirect()->route('gestion.auteurs.index')
            ->with('success', "L'auteur « {$nom} » a été supprimé.");
    }
}
