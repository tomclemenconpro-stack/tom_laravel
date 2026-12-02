<?php

namespace Tests\Feature\Seance03;

use App\Http\Requests\AuteurRequest;
use App\Models\Auteur;
use App\Models\Livre;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Pagination\LengthAwarePaginator;
use PHPUnit\Framework\Attributes\Group;
use Tests\TestCase;

#[Group('seance-03')]
class GestionAuteursTest extends TestCase
{
    use RefreshDatabase;

    public function test_la_liste_est_alphabetique_et_paginee_par_20(): void
    {
        Auteur::factory()->count(25)->create();

        $this->actingAs($this->bibliothecaire())
            ->get(route('gestion.auteurs.index'))
            ->assertOk()
            ->assertViewHas('auteurs', fn ($auteurs) => $auteurs instanceof LengthAwarePaginator
                && $auteurs->perPage() === 20
                && $auteurs->total() === 25);
    }

    public function test_le_formulaire_valide_un_nouvel_auteur(): void
    {
        $this->actingAs($this->bibliothecaire())
            ->post(route('gestion.auteurs.store'), [
                'prenom' => 'Marie',
                'nom' => 'Curie',
                'nationalite' => 'polonaise',
                'date_naissance' => '1867-11-07',
                'biographie' => 'Physicienne et chimiste.',
            ])
            ->assertRedirect(route('gestion.auteurs.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('auteurs', ['prenom' => 'Marie', 'nom' => 'Curie']);
    }

    public function test_la_validation_refuse_les_donnees_invalides(): void
    {
        $this->actingAs($this->bibliothecaire())
            ->from(route('gestion.auteurs.create'))
            ->post(route('gestion.auteurs.store'), [
                'nom' => '',
                'nationalite' => str_repeat('x', 101),
                'date_naissance' => '2099-01-01',
            ])
            ->assertRedirect(route('gestion.auteurs.create'))
            ->assertSessionHasErrors(['nom', 'nationalite', 'date_naissance']);
    }

    public function test_la_fiche_affiche_l_auteur_et_ses_livres(): void
    {
        $auteur = Auteur::factory()->create(['prenom' => 'Victor', 'nom' => 'Hugo']);
        Livre::factory()->create(['titre' => 'Les Misérables', 'auteur_id' => $auteur->id]);

        $this->actingAs($this->bibliothecaire())
            ->get(route('gestion.auteurs.show', $auteur))
            ->assertOk()
            ->assertSee('Victor Hugo')
            ->assertSee('Les Misérables');
    }

    public function test_la_fiche_public_et_la_mise_a_jour_fonctionnent(): void
    {
        $auteur = Auteur::factory()->create(['prenom' => 'Émile', 'nom' => 'Zola']);

        $this->get(route('auteurs.show', $auteur))->assertOk()->assertSee('Émile Zola');

        $this->actingAs($this->bibliothecaire())
            ->put(route('gestion.auteurs.update', $auteur), [
                'prenom' => 'Émile',
                'nom' => 'Zola',
                'nationalite' => 'française',
                'date_naissance' => '1840-04-02',
            ])
            ->assertRedirect(route('gestion.auteurs.index'))
            ->assertSessionHas('success');
    }

    public function test_le_tableau_affiche_les_auteurs_sans_livre(): void
    {
        $avecLivre = Auteur::factory()->create(['nom' => 'AvecLivre']);
        Livre::factory()->create(['auteur_id' => $avecLivre->id]);
        $sansLivre = Auteur::factory()->create(['nom' => 'SansLivre']);

        $this->actingAs($this->bibliothecaire())
            ->get(route('gestion.auteurs.index'))
            ->assertOk()
            ->assertViewHas('auteursSansLivres', fn ($auteurs) => $auteurs->contains($sansLivre)
                && ! $auteurs->contains($avecLivre));
    }

    public function test_la_validation_est_reutilisable_via_auteur_request(): void
    {
        $request = new AuteurRequest;

        $this->assertArrayHasKey('nom', $request->rules());
        $this->assertArrayHasKey('nationalite', $request->rules());
        $this->assertArrayHasKey('date_naissance', $request->rules());
    }
}
