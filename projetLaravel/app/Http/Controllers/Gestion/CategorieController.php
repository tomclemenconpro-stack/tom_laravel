<?php

namespace App\Http\Controllers\Gestion;

use App\Http\Controllers\Controller;
use App\Http\Requests\CategorieRequest;
use App\Models\Categorie;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CategorieController extends Controller
{
    public function index(): View
    {
        return view('gestion.categories.index', [
            'categories' => Categorie::withCount('livres')->orderBy('nom')->get(),
        ]);
    }

    public function create(): View
    {
        return view('gestion.categories.create', ['categorie' => new Categorie]);
    }

    public function store(CategorieRequest $request): RedirectResponse
    {
        $donnees = $request->validated();
        $donnees['slug'] = Str::slug($donnees['nom']);

        $categorie = Categorie::create($donnees);

        return redirect()->route('gestion.categories.index')
            ->with('success', "La catégorie « {$categorie->nom} » a été créée.");
    }

    public function edit(Categorie $categorie): View
    {
        return view('gestion.categories.edit', ['categorie' => $categorie]);
    }

    public function update(CategorieRequest $request, Categorie $categorie): RedirectResponse
    {
        $donnees = $request->validated();
        $donnees['slug'] = Str::slug($donnees['nom']);
        $categorie->update($donnees);

        return redirect()->route('gestion.categories.index')
            ->with('success', "La catégorie « {$categorie->nom} » a été modifiée.");
    }

    public function destroy(Categorie $categorie): RedirectResponse
    {
        if ($categorie->livres()->exists()) {
            return redirect()->route('gestion.categories.index')
                ->with('error', "La catégorie « {$categorie->nom} » contient encore des livres.");
        }

        $nom = $categorie->nom;
        $categorie->delete();

        return redirect()->route('gestion.categories.index')
            ->with('success', "La catégorie « {$nom} » a été supprimée.");
    }
}
