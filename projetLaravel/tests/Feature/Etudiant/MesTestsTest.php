<?php

namespace Tests\Feature\Etudiant;

use App\Models\Livre;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Group;
use Tests\TestCase;

#[Group('seance-08')]
class MesTestsTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_visiteur_ne_peut_pas_ouvrir_ses_emprunts(): void
    {
        $this->get(route('emprunts.mes'))
            ->assertRedirect(route('login'));
    }

    public function test_un_livre_indisponible_ne_propose_pas_de_bouton_emprunter(): void
    {
        $livre = Livre::factory()->indisponible()->create();

        $this->actingAs($this->adherent())
            ->get(route('livres.show', $livre->id))
            ->assertOk()
            ->assertDontSee('Emprunter ce livre')
            ->assertSee('Ce livre n’est pas disponible actuellement.');
    }
}
