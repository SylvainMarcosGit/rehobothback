<?php

namespace Database\Seeders;

use App\Models\Formation;
use Illuminate\Database\Seeder;

/**
 * Aligne les 5 formations existantes sur le prospectus officiel (vouvoiement +
 * libellés exacts des classes). Idempotent et non destructif : met à jour les
 * champs texte et remplace les niveaux, SANS toucher aux inscriptions, vidéos
 * ni publications.
 *
 * Exécution : php artisan db:seed --class=ProspectusSeeder
 */
class ProspectusSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'lundi' => [
                'theme' => 'Foi & Maturité',
                'title' => 'Réussir avec Dieu dans sa vie spirituelle',
                'subtitle' => 'Formation Spirituelle & Maturité',
                'description' => 'Une formation pour renforcer votre relation avec Dieu, développer votre maturité spirituelle et vous équiper pour une vie chrétienne victorieuse.',
                'levels' => [
                    ['001', 'Garantissez votre vie éternelle'],
                    ['101', 'Restaurez votre royauté'],
                    ['201', 'Grandissez et devenez spirituellement fort'],
                    ['301', 'Enclenchez votre prospérité à tous égards'],
                ],
            ],
            'mardi' => [
                'theme' => 'Profession & Destinée',
                'title' => 'Réussir avec Dieu dans sa destinée et sa vie professionnelle',
                'subtitle' => 'Formation Spirituelle & Professionnelle',
                'description' => 'Découvrez votre appel, développez vos compétences et apprenez à bâtir un ministère ou une entreprise selon les principes du Royaume.',
                'levels' => [
                    ['001', 'Les lois spirituelles du travail'],
                    ['101', 'Trouvez votre travail'],
                    ['201', 'Entreprenez votre travail sous un leader (intrapreneurs / emploi)'],
                    ['301', 'Entreprenez votre travail (entrepreneurs)'],
                    ['401', 'Rendez votre travail international'],
                    ['501', "Préparez le transfert d'héritage"],
                ],
            ],
            'mercredi' => [
                'theme' => 'Mariage et Relations',
                'title' => 'Réussir avec Dieu dans sa vie maritale et relationnelle',
                'subtitle' => 'Formation Maritale & Relationnelle',
                'description' => 'Des enseignements pratiques et bibliques pour construire un mariage et des relations durables, solides et équilibrés.',
                'levels' => [
                    ['001', 'Single Meet Up — pensez mariage, faites le bon choix'],
                    ['101', 'Me & You Meet Up — cheminement & fiançailles'],
                    ['201', "Mariage inébranlable — les secrets d'un mariage réussi"],
                    ['301', 'Parents 2.0 : faites de vos enfants des disciples de Christ'],
                ],
            ],
            'jeudi' => [
                'theme' => 'Finances et Matériels',
                'title' => 'Réussir avec Dieu dans sa vie financière et matérielle',
                'subtitle' => 'Formation Financière & Matérielle',
                'description' => "Apprenez les principes bibliques de gestion, d'abondance et de prospérité, pour devenir un bon gestionnaire des ressources que Dieu vous confie.",
                'levels' => [
                    ['001', 'Triomphez de la pauvreté'],
                    ['101', 'Les lois spirituelles de la prospérité financière'],
                    ['201', "Mettez de l'ordre dans vos finances personnelles"],
                    ['301', 'Manifestez les 3 niveaux bibliques de la richesse'],
                ],
            ],
            'vendredi' => [
                'theme' => 'Triomphe & Victoire',
                'title' => 'Réussir avec Dieu dans ses combats',
                'subtitle' => "05 classes de prières pour vous soutenir jusqu'à votre témoignage de victoire",
                'description' => "05 classes de prières pour vous soutenir jusqu'à votre témoignage de victoire.",
                'levels' => [
                    ['001', 'Triomphez des défis liés à votre maturité en Christ'],
                    ['101', 'Triomphez des défis liés à votre destinée et à votre profession'],
                    ['201', 'Triomphez des défis liés à votre mariage et à vos relations'],
                    ['301', 'Triomphez des défis liés à vos finances'],
                    ['401', 'Triomphez des défis liés à votre santé'],
                ],
            ],
        ];

        foreach ($data as $id => $f) {
            $formation = Formation::find($id);
            if (! $formation) {
                continue;
            }

            $formation->update([
                'theme'       => $f['theme'],
                'title'       => $f['title'],
                'subtitle'    => $f['subtitle'],
                'description' => $f['description'],
            ]);

            // Remplace les niveaux (aucune référence externe sur les niveaux).
            $formation->levels()->delete();
            foreach ($f['levels'] as $i => [$code, $label]) {
                $formation->levels()->create([
                    'code'       => $code,
                    'label'      => $label,
                    'sort_order' => $i,
                ]);
            }
        }

        // Programme mensuel Fit & Faith — créé s'il n'existe pas (identité charte).
        $fitFaith = Formation::updateOrCreate(
            ['id' => 'fit-faith'],
            [
                'day'          => 'Dernier vendredi du mois',
                'day_short'    => 'F&F',
                'time'         => '19h30 – 22h00',
                'theme'        => 'Fit & Faith',
                'title'        => 'Réussir avec Dieu dans sa santé et son hygiène corporelle',
                'subtitle'     => 'Santé & Hygiène corporelle',
                'description'  => 'Prenez soin de votre corps, temple du Saint-Esprit : nutrition, diététique et remise en forme selon la sagesse de Dieu. Tous les derniers vendredis du mois.',
                'color'        => '#1e3a8a',
                'color_dark'   => '#14275f',
                'gradient'     => 'linear-gradient(135deg, #0a1533, #14275f, #1e3a8a)',
                'badge_accent' => '#d4af37',
                'sort_order'   => 5,
            ]
        );
        $fitFaith->levels()->delete();
        foreach ([['001', 'Nutrition'], ['101', 'Diététique divine'], ['201', 'Fitness']] as $i => [$code, $label]) {
            $fitFaith->levels()->create(['code' => $code, 'label' => $label, 'sort_order' => $i]);
        }
    }
}
