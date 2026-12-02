<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * php artisan db:seed  (ou  php artisan migrate:fresh --seed)
     * L'ordre compte : les livres ont besoin des catégories.
     */
    public function run(): void
    {
        $this->call([
            CategorieSeeder::class,
            LivreSeeder::class,
        ]);

        foreach ([
            'admin' => 'admin@bibliotech.test',
            'bibliothecaire' => 'bibliothecaire@bibliotech.test',
            'adherent' => 'adherent@bibliotech.test',
        ] as $role => $email) {
            $user = User::firstOrCreate(
                ['email' => $email],
                ['name' => ucfirst($role), 'password' => 'password']
            );
            $user->forceFill(['role' => $role])->save();
        }
    }
}
