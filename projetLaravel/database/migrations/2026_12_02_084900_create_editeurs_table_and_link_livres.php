<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('editeurs', function (Blueprint $table) {
            $table->id();
            $table->string('nom')->unique();
            $table->string('ville')->nullable();
            $table->string('site_web')->nullable();
            $table->timestamps();
        });

        Schema::table('livres', function (Blueprint $table) {
            $table->foreignId('editeur_id')->nullable()->after('auteur_id')
                ->constrained('editeurs')->nullOnDelete();
        });

        if (! Schema::hasColumn('livres', 'editeur')) {
            return;
        }

        $aliasNoms = [
            'ed. gallimard' => 'gallimard',
            'editions gallimard' => 'gallimard',
            'éditions gallimard' => 'gallimard',
        ];
        $nomsCanoniques = ['gallimard' => 'Gallimard'];
        $editeurs = [];

        foreach (DB::table('livres')->whereNotNull('editeur')->distinct()->pluck('editeur') as $nomBrut) {
            $nom = preg_replace('/\s+/u', ' ', trim($nomBrut));

            if ($nom === '') {
                continue;
            }

            $cle = mb_strtolower($nom, 'UTF-8');
            $cle = $aliasNoms[$cle] ?? $cle;

            if (! isset($editeurs[$cle])) {
                $editeurs[$cle] = DB::table('editeurs')->insertGetId([
                    'nom' => $nomsCanoniques[$cle] ?? $nom,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::table('livres')->where('editeur', $nomBrut)->update(['editeur_id' => $editeurs[$cle]]);
        }

        Schema::table('livres', function (Blueprint $table) {
            $table->dropColumn('editeur');
        });
    }

    public function down(): void
    {
        if (! Schema::hasColumn('livres', 'editeur')) {
            Schema::table('livres', function (Blueprint $table) {
                $table->string('editeur')->nullable()->after('titre');
            });
        }

        $livres = DB::table('livres')
            ->leftJoin('editeurs', 'livres.editeur_id', '=', 'editeurs.id')
            ->select('livres.id', 'editeurs.nom')
            ->get();

        foreach ($livres as $livre) {
            DB::table('livres')->where('id', $livre->id)->update(['editeur' => $livre->nom]);
        }

        Schema::table('livres', function (Blueprint $table) {
            $table->dropConstrainedForeignId('editeur_id');
        });

        Schema::dropIfExists('editeurs');
    }
};
