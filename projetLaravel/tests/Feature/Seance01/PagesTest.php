<?php

namespace Tests\Feature\Seance01;

use App\Models\Categorie;
use App\Models\Livre;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use PHPUnit\Framework\Attributes\Group;
use Tests\TestCase;

/**
 * SÉANCE 1 — Routes, contrôleurs, vues
 *
 *   php artisan test --group=seance-01
 */
#[Group('seance-01')]
class PagesTest extends TestCase
{
    use RefreshDatabase;

    // ── Mission 1.2 🟢 — Page Contact ─────────────────────────────

    public function test_m2_la_page_contact_existe_et_porte_le_nom_contact(): void
    {
        $this->get(route('contact'))
            ->assertOk()
            ->assertSee('Horaires');

        $this->assertSame(url('/contact'), route('contact'));
    }

    public function test_m2_le_menu_contient_un_lien_vers_contact(): void
    {
        $this->get('/')->assertSee(route('contact'), false);
    }

    public function test_la_presentation_statique_affiche_adresse_et_horaires(): void
    {
        $this->get(route('about'))
            ->assertOk()
            ->assertSee('Adresse : à compléter')
            ->assertSee('Horaires d’ouverture')
            ->assertSee('Mardi et jeudi');
    }

    public function test_la_page_nouveautes_affiche_les_six_derniers_livres_disponibles(): void
    {
        foreach (range(1, 7) as $numero) {
            $date = now()->subDays(8 - $numero);
            Livre::factory()->create([
                'titre' => "Nouveauté $numero",
                'created_at' => $date,
                'updated_at' => $date,
            ]);
        }

        Livre::factory()->indisponible()->create([
            'titre' => 'Nouveauté indisponible',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->get(route('nouveautes'))
            ->assertOk()
            ->assertSeeInOrder([
                'Nouveauté 7',
                'Nouveauté 6',
                'Nouveauté 5',
                'Nouveauté 4',
                'Nouveauté 3',
                'Nouveauté 2',
            ])
            ->assertDontSee('Nouveauté 1')
            ->assertDontSee('Nouveauté indisponible')
            ->assertViewHas('livres', fn ($livres) => $livres->count() === 6);

        $this->get('/')
            ->assertSee(route('nouveautes'), false);
    }

    // ── Mission 1.3 🟡 — Liste des catégories ─────────────────────

    public function test_m3_la_page_categories_liste_les_categories_actives(): void
    {
        $roman = Categorie::factory()->create(['nom' => 'Roman']);
        Categorie::factory()->inactive()->create(['nom' => 'Archives']);

        $this->get(route('categories.index'))
            ->assertOk()
            ->assertSee('Roman')
            ->assertDontSee('Archives');
    }

    public function test_m3_le_menu_contient_un_lien_vers_categories(): void
    {
        $this->get('/')->assertSee(route('categories.index'), false);
    }

    public function test_m3_chaque_categorie_affiche_son_nombre_de_livres(): void
    {
        $policier = Categorie::factory()->create(['nom' => 'Policier']);
        Livre::factory()->count(2)->create(['categorie_id' => $policier->id]);

        $this->get(route('categories.index'))
            ->assertSee('Policier')
            ->assertViewHas('categories', fn ($categories) => $categories->first()->livres_count === 2
                && $categories->first()->livres_disponibles_count === 2);
    }

    public function test_le_tableau_de_bord_compte_les_livres_disponibles_et_trie_les_fonds(): void
    {
        $fondsImportant = Categorie::factory()->create(['nom' => 'Romans']);
        $fondsRestreint = Categorie::factory()->create(['nom' => 'Poésie']);
        $fondsArchive = Categorie::factory()->inactive()->create(['nom' => 'Archives']);

        Livre::factory()->count(2)->create(['categorie_id' => $fondsImportant->id]);
        Livre::factory()->indisponible()->create(['categorie_id' => $fondsImportant->id]);
        Livre::factory()->create(['categorie_id' => $fondsRestreint->id]);
        Livre::factory()->create(['categorie_id' => $fondsArchive->id]);

        $this->get(route('categories.index'))
            ->assertOk()
            ->assertSeeInOrder(['Romans', 'Poésie'])
            ->assertDontSee('Archives')
            ->assertViewHas('categories', fn ($categories) => $categories->count() === 2
                && $categories->first()->is($fondsImportant)
                && $categories->first()->livres_count === 3
                && $categories->first()->livres_disponibles_count === 2
                && $categories->last()->livres_count === 1
                && $categories->last()->livres_disponibles_count === 1);
    }

    // ── Mission 1.4 🟡 — Livres d'une catégorie ───────────────────

    public function test_m4_la_page_d_une_categorie_liste_ses_livres_seulement(): void
    {
        $sf = Categorie::factory()->create(['nom' => 'Science-fiction', 'slug' => 'science-fiction']);
        $jeunesse = Categorie::factory()->create(['nom' => 'Jeunesse', 'slug' => 'jeunesse']);
        Livre::factory()->create(['titre' => 'Fondation', 'categorie_id' => $sf->id]);
        Livre::factory()->create(['titre' => 'Le Petit Prince', 'categorie_id' => $jeunesse->id]);

        $this->get(route('categories.show', 'science-fiction'))
            ->assertOk()
            ->assertSee('Science-fiction')
            ->assertSee('Fondation')
            ->assertDontSee('Le Petit Prince');

        $this->assertSame(url('/categories/science-fiction'), route('categories.show', 'science-fiction'));
    }

    public function test_m4_un_slug_inconnu_renvoie_404(): void
    {
        $this->assertTrue(Route::has('categories.show'), 'La route categories.show n\'existe pas.');
        $this->get('/categories/n-existe-pas')->assertNotFound();
    }
}
