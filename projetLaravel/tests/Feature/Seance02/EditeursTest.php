<?php

namespace Tests\Feature\Seance02;

use App\Models\Editeur;
use App\Models\Livre;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use PHPUnit\Framework\Attributes\Group;
use Tests\TestCase;

#[Group('seance-02')]
class EditeursTest extends TestCase
{
    use RefreshDatabase;

    public function test_la_table_editeurs_et_la_relation_vers_les_livres_existent(): void
    {
        $this->assertTrue(Schema::hasColumns('editeurs', [
            'id', 'nom', 'ville', 'site_web', 'created_at', 'updated_at',
        ]));
        $this->assertTrue(Schema::hasColumn('livres', 'editeur_id'));

        $editeur = Editeur::factory()->create();
        $livre = Livre::factory()->create(['editeur_id' => $editeur->id]);

        $this->assertTrue($livre->editeur->is($editeur));
        $this->assertTrue($editeur->livres->first()->is($livre));
    }

    public function test_le_tableau_classe_les_editeurs_et_met_en_evidence_les_cinq_premiers(): void
    {
        foreach (range(1, 6) as $numero) {
            $editeur = Editeur::factory()->create(['nom' => "Maison $numero"]);
            Livre::factory()->count(7 - $numero)->create(['editeur_id' => $editeur->id]);
        }

        $this->get(route('editeurs.index'))
            ->assertOk()
            ->assertSeeInOrder(['Maison 1', 'Maison 2', 'Maison 3', 'Maison 4', 'Maison 5', 'Maison 6'])
            ->assertSee('Top 1')
            ->assertSee('Top 5')
            ->assertDontSee('Top 6')
            ->assertViewHas('editeurs', fn ($editeurs) => $editeurs->first()->livres_count === 6
                && $editeurs->last()->livres_count === 1);
    }

    public function test_la_fiche_editeur_affiche_ses_coordonnees_et_ses_livres(): void
    {
        $editeur = Editeur::factory()->create([
            'nom' => 'Éditions du Test',
            'ville' => 'Lyon',
            'site_web' => 'https://editeur.test',
        ]);
        Livre::factory()->create(['titre' => 'Livre publié', 'editeur_id' => $editeur->id]);

        $this->get(route('editeurs.show', $editeur))
            ->assertOk()
            ->assertSee('Éditions du Test')
            ->assertSee('Lyon')
            ->assertSee('https://editeur.test')
            ->assertSee('Livre publié');
    }

    public function test_la_recherche_trouve_un_livre_par_son_editeur(): void
    {
        $editeur = Editeur::factory()->create(['nom' => 'Éditions Boréales']);
        Livre::factory()->create(['titre' => 'Le livre du nord', 'editeur_id' => $editeur->id]);
        Livre::factory()->create(['titre' => 'Un autre ouvrage']);

        $this->get(route('livres.search', ['q' => 'Boréales']))
            ->assertOk()
            ->assertSee('Le livre du nord')
            ->assertDontSee('Un autre ouvrage');
    }

    public function test_le_personnel_peut_creer_un_editeur_et_l_associer_a_un_livre(): void
    {
        $this->actingAs($this->bibliothecaire())
            ->post(route('gestion.editeurs.store'), [
                'nom' => 'Éditions du Rivage',
                'ville' => 'Nantes',
                'site_web' => 'https://rivage.test',
            ])
            ->assertRedirect(route('gestion.editeurs.index'))
            ->assertSessionHasNoErrors();

        $editeur = Editeur::where('nom', 'Éditions du Rivage')->firstOrFail();
        $livre = Livre::factory()->create();

        $this->actingAs($this->bibliothecaire())
            ->put(route('gestion.livres.update', $livre), [
                'titre' => $livre->titre,
                'auteur_id' => $livre->auteur_id,
                'editeur_id' => $editeur->id,
                'categorie_id' => $livre->categorie_id,
                'annee' => $livre->annee,
                'nb_pages' => $livre->nb_pages,
                'isbn' => $livre->isbn,
                'resume' => $livre->resume,
                'disponible' => 1,
            ])
            ->assertRedirect(route('gestion.livres.index'))
            ->assertSessionHasNoErrors();

        $this->assertSame($editeur->id, $livre->fresh()->editeur_id);
    }

    public function test_supprimer_un_editeur_conserve_ses_livres(): void
    {
        $editeur = Editeur::factory()->create();
        $livre = Livre::factory()->create(['editeur_id' => $editeur->id]);

        $this->actingAs($this->bibliothecaire())
            ->delete(route('gestion.editeurs.destroy', $editeur))
            ->assertRedirect(route('gestion.editeurs.index'))
            ->assertSessionHas('success');

        $this->assertModelExists($livre);
        $this->assertNull($livre->fresh()->editeur_id);
    }

    public function test_la_reprise_des_donnees_de_demo_associe_des_livres_a_des_editeurs(): void
    {
        $this->seed();

        $this->assertSame(5, Editeur::count());
        $this->assertGreaterThan(0, Livre::whereNotNull('editeur_id')->count());
    }

    public function test_la_migration_regroupe_les_variantes_connues_sans_perdre_les_livres(): void
    {
        $editeur = Editeur::factory()->create();
        $livres = Livre::factory()->count(2)->create(['editeur_id' => $editeur->id]);

        Schema::table('livres', function ($table) {
            $table->dropConstrainedForeignId('editeur_id');
            $table->string('editeur')->nullable();
        });
        Schema::drop('editeurs');

        DB::table('livres')->where('id', $livres[0]->id)->update(['editeur' => 'Gallimard']);
        DB::table('livres')->where('id', $livres[1]->id)->update(['editeur' => 'Ed. Gallimard']);

        $migration = require database_path('migrations/2026_12_02_084900_create_editeurs_table_and_link_livres.php');
        $migration->up();

        $gallimard = Editeur::where('nom', 'Gallimard')->firstOrFail();

        $this->assertSame(1, Editeur::count());
        $this->assertSame(2, $gallimard->livres()->count());
        $this->assertSame(2, Livre::count());
        $this->assertFalse(Schema::hasColumn('livres', 'editeur'));
    }
}
