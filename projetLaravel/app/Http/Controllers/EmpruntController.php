<?php

namespace App\Http\Controllers;

use App\Exceptions\EmpruntImpossible;
use App\Models\Livre;
use App\Services\ServiceEmprunt;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmpruntController extends Controller
{
    public function store(Request $request, Livre $livre, ServiceEmprunt $service): RedirectResponse
    {
        try {
            $service->emprunter($request->user(), $livre);
        } catch (EmpruntImpossible $exception) {
            return back()->with('error', $exception->getMessage());
        }

        return back()->with('success', 'Votre emprunt est enregistré. Le livre est à retourner sous 21 jours.');
    }

    public function mes(Request $request): View
    {
        $emprunts = $request->user()
            ->emprunts()
            ->enCours()
            ->with('livre')
            ->orderBy('retour_prevu_le')
            ->get();

        return view('emprunts.mes', ['emprunts' => $emprunts]);
    }
}
