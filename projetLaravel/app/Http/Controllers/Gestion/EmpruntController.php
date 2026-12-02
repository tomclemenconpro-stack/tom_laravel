<?php

namespace App\Http\Controllers\Gestion;

use App\Exceptions\EmpruntImpossible;
use App\Http\Controllers\Controller;
use App\Models\Emprunt;
use App\Services\ServiceEmprunt;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class EmpruntController extends Controller
{
    public function retards(): View
    {
        $emprunts = Emprunt::enRetard()
            ->with(['user', 'livre'])
            ->orderBy('retour_prevu_le')
            ->get();

        return view('gestion.emprunts.retards', ['emprunts' => $emprunts]);
    }

    public function retour(Emprunt $emprunt, ServiceEmprunt $service): RedirectResponse
    {
        try {
            $service->retourner($emprunt);
        } catch (EmpruntImpossible $exception) {
            return back()->with('error', $exception->getMessage());
        }

        return back()->with('success', "Le retour de « {$emprunt->livre->titre} » a été enregistré.");
    }
}
