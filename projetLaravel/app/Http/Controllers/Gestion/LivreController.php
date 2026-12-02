<?php

namespace App\Http\Controllers\Gestion;

use App\Http\Controllers\Controller;
use App\Http\Requests\LivreRequest;
use App\Models\Auteur;
use App\Models\Categorie;
use App\Models\Editeur;
use App\Models\Livre;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LivreController extends Controller
{
    public function index(Request $request): View
    {
        $filtres = $request->validate([
            'q' => ['nullable', 'string', 'max:255'],
            'categorie' => ['nullable', 'integer', 'exists:categories,id'],
        ]);
        $terme = trim($filtres['q'] ?? '');

        $livres = Livre::with(['auteur', 'categorie', 'editeur'])
            ->when($terme !== '', fn ($query) => $query->recherche($terme))
            ->when(
                isset($filtres['categorie']),
                fn ($query) => $query->where('categorie_id', $filtres['categorie'])
            )
            ->orderBy('titre')
            ->paginate(15)
            ->withQueryString();

        return view('gestion.livres.index', [
            'livres' => $livres,
            'categories' => Categorie::orderBy('nom')->get(),
        ]);
    }

    public function create(): View
    {
        return view('gestion.livres.create', [
            'livre' => new Livre,
            'auteurs' => Auteur::orderBy('nom')->get(),
            'editeurs' => Editeur::orderBy('nom')->get(),
            'categories' => Categorie::orderBy('nom')->get(),
        ]);
    }

    public function store(LivreRequest $request): RedirectResponse
    {
        $donnees = $request->validated();
        $donnees['disponible'] = $request->boolean('disponible');

        $livre = Livre::create($donnees);

        return redirect()->route('gestion.livres.index')
            ->with('success', "« {$livre->titre} » a été ajouté.");
    }

    public function edit(Livre $livre): View
    {
        return view('gestion.livres.edit', [
            'livre' => $livre,
            'auteurs' => Auteur::orderBy('nom')->get(),
            'editeurs' => Editeur::orderBy('nom')->get(),
            'categories' => Categorie::orderBy('nom')->get(),
        ]);
    }

    public function show(Livre $livre): View
    {
        $livre->load(['auteur', 'categorie', 'editeur']);

        return view('gestion.livres.show', ['livre' => $livre]);
    }

    public function update(LivreRequest $request, Livre $livre): RedirectResponse
    {
        $donnees = $request->validated();
        $donnees['disponible'] = $request->boolean('disponible');
        $livre->update($donnees);

        return redirect()->route('gestion.livres.index')
            ->with('success', "« {$livre->titre} » a été modifié.");
    }

    public function destroy(Livre $livre): RedirectResponse
    {
        $titre = $livre->titre;
        $livre->delete();

        return redirect()->route('gestion.livres.index')
            ->with('success', "« {$titre} » a été retiré du catalogue.");
    }
}
