<?php

namespace Database\Seeders;

use App\Models\Cours;
use App\Models\Enseignant;
use App\Models\Etudiant;
use App\Models\Filiere;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Données de démonstration (noms générés au hasard, à remplacer par les vraies données).
 * Lancer avec : php artisan migrate:fresh --seed
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 0. Comptes de test pour se connecter (mot de passe : password)
        User::create(['name' => 'Administrateur', 'email' => 'admin@universite.ml', 'password' => 'password', 'role' => 'admin']);
        User::create(['name' => 'Utilisateur test', 'email' => 'user@universite.ml', 'password' => 'password', 'role' => 'user']);

        // 1. Filières fixes
        $filieres = collect([
            ['code' => 'GIP', 'nom' => 'Génie Informatique et Programmation', 'description' => 'Développement logiciel, web et mobile.'],
            ['code' => 'RIT', 'nom' => 'Réseaux Informatiques et Télécoms',   'description' => 'Réseaux, systèmes et télécommunications.'],
            ['code' => 'GEC', 'nom' => 'Gestion et Comptabilité',              'description' => 'Comptabilité, finance et gestion.'],
            ['code' => 'MKT', 'nom' => 'Marketing et Communication',           'description' => 'Marketing, communication et vente.'],
        ])->map(fn ($f) => Filiere::create($f));

        // 2. Enseignants
        $enseignants = Enseignant::factory()->count(8)->create();

        // 3. Étudiants répartis dans les filières
        foreach ($filieres as $filiere) {
            Etudiant::factory()->count(8)->create(['filiere_id' => $filiere->id]);
        }

        // 4. Cours : 4 par filière, chacun confié à un enseignant
        $intitules = [
            'GIP' => ['Programmation Kotlin', 'Développement web Laravel', 'Bases de données', 'Génie logiciel'],
            'RIT' => ['Administration réseau', 'Sécurité des réseaux', 'Systèmes Linux', 'Virtualisation'],
            'GEC' => ['Comptabilité générale', 'Fiscalité', 'Analyse financière', 'Droit des affaires'],
            'MKT' => ['Marketing digital', 'Communication d\'entreprise', 'Techniques de vente', 'Études de marché'],
        ];

        foreach ($filieres as $filiere) {
            foreach ($intitules[$filiere->code] as $i => $intitule) {
                Cours::create([
                    'code'           => $filiere->code.'30'.($i + 1),
                    'intitule'       => $intitule,
                    'description'    => 'Cours de '.mb_strtolower($intitule).' en filière '.$filiere->code.'.',
                    'volume_horaire' => [30, 40, 45, 60][$i],
                    'filiere_id'     => $filiere->id,
                    'enseignant_id'  => $enseignants->random()->id,
                ]);
            }
        }
    }
}
