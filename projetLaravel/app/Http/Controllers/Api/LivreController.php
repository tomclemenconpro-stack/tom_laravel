<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LivreRequest;
use App\Http\Resources\LivreResource;
use App\Models\Livre;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class LivreController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $livres = Livre::with(['auteur', 'categorie'])
            ->when(
                $request->filled('categorie'),
                fn ($query) => $query->parCategorieSlug($request->query('categorie'))
            )
            ->when(
                $request->filled('disponible'),
                fn ($query) => $query->where('disponible', $request->boolean('disponible'))
            )
            ->orderBy('titre')
            ->paginate(20);

        return LivreResource::collection($livres);
    }

    public function show(Livre $livre): LivreResource
    {
        return new LivreResource($livre->load(['auteur', 'categorie']));
    }

    public function store(LivreRequest $request): JsonResponse
    {
        $livre = Livre::create($request->validated());
        $livre->load(['auteur', 'categorie']);

        return (new LivreResource($livre))->response()->setStatusCode(201);
    }
}
