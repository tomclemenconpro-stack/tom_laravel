<?php

namespace App\Services;

use App\Exceptions\EmpruntImpossible;
use App\Models\Emprunt;
use App\Models\Livre;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ServiceEmprunt
{
    public const DUREE_JOURS = 21;

    public function emprunter(User $adherent, Livre $livre): Emprunt
    {
        return DB::transaction(function () use ($adherent, $livre) {
            $adherentVerrouille = User::query()
                ->lockForUpdate()
                ->findOrFail($adherent->id);
            $livreVerrouille = Livre::query()
                ->lockForUpdate()
                ->findOrFail($livre->id);

            if (! $livreVerrouille->disponible) {
                throw new EmpruntImpossible('Ce livre n’est plus disponible.');
            }

            $empruntsEnCours = Emprunt::enCours()
                ->where('user_id', $adherentVerrouille->id)
                ->count();

            if ($empruntsEnCours >= 3) {
                throw new EmpruntImpossible('Vous avez déjà atteint la limite de 3 emprunts en cours.');
            }

            $emprunt = $adherentVerrouille->emprunts()->create([
                'livre_id' => $livreVerrouille->id,
                'emprunte_le' => today(),
                'retour_prevu_le' => today()->addDays(self::DUREE_JOURS),
            ]);

            $livreVerrouille->update(['disponible' => false]);

            return $emprunt;
        });
    }

    public function retourner(Emprunt $emprunt): Emprunt
    {
        return DB::transaction(function () use ($emprunt) {
            $empruntVerrouille = Emprunt::query()
                ->lockForUpdate()
                ->findOrFail($emprunt->id);

            if ($empruntVerrouille->rendu_le !== null) {
                throw new EmpruntImpossible('Ce livre a déjà été rendu.');
            }

            $livre = Livre::query()
                ->lockForUpdate()
                ->findOrFail($empruntVerrouille->livre_id);

            $empruntVerrouille->update(['rendu_le' => today()]);
            $livre->update(['disponible' => true]);

            return $empruntVerrouille;
        });
    }
}
