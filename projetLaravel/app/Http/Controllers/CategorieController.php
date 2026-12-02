<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use Illuminate\View\View;

class CategorieController extends Controller
{
    public function index(): View
    {
        $categories = Categorie::actives()
            ->withCount([
                'livres',
                'livres as livres_disponibles_count' => fn ($query) => $query->where('disponible', true),
            ])
            ->orderByDesc('livres_count')
            ->orderBy('nom')
            ->get();

        return view('categories.index', ['categories' => $categories]);
    }

    public function show(string $slug): View
    {
        $categorie = Categorie::actives()
            ->where('slug', $slug)
            ->firstOrFail();

        $livres = $categorie->livres()->with('categorie')->orderBy('titre')->get();

        return view('categories.show', [
            'categorie' => $categorie,
            'livres' => $livres,
        ]);
    }
}
