<?php

namespace Database\Seeders;

use App\Models\Parametre;
use App\Models\Personnels;
use App\Models\Sections;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'asibf@sgi.local'],
            [
                'name' => 'ASIBF',
                'password' => 'password',
                'email_verified_at' => now(),
                'is_admin' => true,
                'actif' => true,
            ],
        );

        Parametre::actuel();

        if (Sections::query()->doesntExist()) {
            Sections::query()->insert([
                ['ref_sect' => 'DG', 'lib_sect' => 'Direction générale', 'numid_sect' => 1],
                ['ref_sect' => 'COMPTA', 'lib_sect' => 'Comptabilité', 'numid_sect' => 2],
                ['ref_sect' => 'PARC', 'lib_sect' => 'Parc automobile', 'numid_sect' => 3],
                ['ref_sect' => 'RH', 'lib_sect' => 'Ressources humaines', 'numid_sect' => 4],
            ]);
        }

        if (Personnels::query()->doesntExist()) {
            Personnels::query()->insert([
                ['matri_emp' => 'ASIBF', 'nom_emp' => 'ASIBF', 'prenom_emp' => 'Administration', 'profession' => 'Administrateur', 'statut' => 'PERMANENT'],
                ['matri_emp' => 'AG-SEC', 'nom_emp' => 'Chef', 'prenom_emp' => 'de section', 'profession' => 'Chef de section', 'statut' => 'PERMANENT'],
                ['matri_emp' => 'AG-CTRL', 'nom_emp' => 'Contrôle', 'prenom_emp' => 'de gestion', 'profession' => 'Contrôle de gestion', 'statut' => 'PERMANENT'],
            ]);
        }
    }
}
