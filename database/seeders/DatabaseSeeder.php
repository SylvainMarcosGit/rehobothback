<?php

namespace Database\Seeders;

use App\Models\Formation;
use App\Models\Publication;
use App\Models\Registration;
use App\Models\Video;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Or métallique de la marque (logo couronné, commun à tous les visuels)
        $gold = '#d4af37';

        $formations = [
            [
                'id' => 'lundi', 'day' => 'Lundi', 'day_short' => 'LUN', 'time' => '19h30 – 22h00',
                'theme' => 'Foi & Maturité',
                'title' => 'Réussir avec Dieu dans sa vie spirituelle',
                'subtitle' => 'Formation Spirituelle & Maturité',
                'description' => 'Une formation pour renforcer votre relation avec Dieu, développer votre maturité spirituelle et vous équiper pour une vie chrétienne victorieuse.',
                'color' => '#7c3aed', 'color_dark' => '#5b21b6',
                'gradient' => 'linear-gradient(135deg, #2e1065, #5b21b6, #7c3aed)', 'badge_accent' => $gold,
                'levels' => [
                    ['001', 'Garantissez votre vie éternelle'],
                    ['101', 'Restaurez votre royauté'],
                    ['201', 'Grandissez et devenez spirituellement fort'],
                    ['301', 'Enclenchez votre prospérité à tous égards'],
                ],
            ],
            [
                'id' => 'mardi', 'day' => 'Mardi', 'day_short' => 'MAR', 'time' => '19h30 – 22h00',
                'theme' => 'Profession & Destinée',
                'title' => 'Réussir avec Dieu dans sa destinée et sa vie professionnelle',
                'subtitle' => 'Formation Spirituelle & Professionnelle',
                'description' => 'Découvrez votre appel, développez vos compétences et apprenez à bâtir un ministère ou une entreprise selon les principes du Royaume.',
                'color' => '#2563eb', 'color_dark' => '#1e3a8a',
                'gradient' => 'linear-gradient(135deg, #0a1f4e, #1e3a8a, #2563eb)', 'badge_accent' => $gold,
                'levels' => [
                    ['001', 'Les lois spirituelles du travail'],
                    ['101', 'Trouvez votre travail'],
                    ['201', 'Entreprenez votre travail sous un leader (intrapreneurs / emploi)'],
                    ['301', 'Entreprenez votre travail (entrepreneurs)'],
                    ['401', 'Rendez votre travail international'],
                    ['501', "Préparez le transfert d'héritage"],
                ],
            ],
            [
                'id' => 'mercredi', 'day' => 'Mercredi', 'day_short' => 'MER', 'time' => '19h30 – 22h00',
                'theme' => 'Mariage et Relations',
                'title' => 'Réussir avec Dieu dans sa vie maritale et relationnelle',
                'subtitle' => 'Formation Maritale & Relationnelle',
                'description' => 'Des enseignements pratiques et bibliques pour construire un mariage et des relations durables, solides et équilibrés.',
                'color' => '#db2777', 'color_dark' => '#9d174d',
                'gradient' => 'linear-gradient(135deg, #4a0d2b, #9d174d, #db2777)', 'badge_accent' => $gold,
                'levels' => [
                    ['001', 'Single Meet Up — pensez mariage, faites le bon choix'],
                    ['101', 'Me & You Meet Up — cheminement & fiançailles'],
                    ['201', "Mariage inébranlable — les secrets d'un mariage réussi"],
                    ['301', 'Parents 2.0 : faites de vos enfants des disciples de Christ'],
                ],
            ],
            [
                'id' => 'jeudi', 'day' => 'Jeudi', 'day_short' => 'JEU', 'time' => '19h30 – 22h00',
                'theme' => 'Finances et Matériels',
                'title' => 'Réussir avec Dieu dans sa vie financière et matérielle',
                'subtitle' => 'Formation Financière & Matérielle',
                'description' => "Apprenez les principes bibliques de gestion, d'abondance et de prospérité, pour devenir un bon gestionnaire des ressources que Dieu vous confie.",
                'color' => '#059669', 'color_dark' => '#065f46',
                'gradient' => 'linear-gradient(135deg, #012a1a, #065f46, #059669)', 'badge_accent' => $gold,
                'levels' => [
                    ['001', 'Triomphez de la pauvreté'],
                    ['101', 'Les lois spirituelles de la prospérité financière'],
                    ['201', "Mettez de l'ordre dans vos finances personnelles"],
                    ['301', 'Manifestez les 3 niveaux bibliques de la richesse'],
                ],
            ],
            [
                'id' => 'vendredi', 'day' => 'Vendredi', 'day_short' => 'VEN', 'time' => '19h30 – 22h00',
                'theme' => 'Triomphe & Victoire',
                'title' => 'Réussir avec Dieu dans ses combats',
                'subtitle' => "05 classes de prières pour vous soutenir jusqu'à votre témoignage de victoire",
                'description' => "05 classes de prières pour vous soutenir jusqu'à votre témoignage de victoire.",
                'color' => '#ea580c', 'color_dark' => '#9a3412',
                'gradient' => 'linear-gradient(135deg, #4a1503, #9a3412, #ea580c)', 'badge_accent' => $gold,
                'levels' => [
                    ['001', 'Triomphez des défis liés à votre maturité en Christ'],
                    ['101', 'Triomphez des défis liés à votre destinée et à votre profession'],
                    ['201', 'Triomphez des défis liés à votre mariage et à vos relations'],
                    ['301', 'Triomphez des défis liés à vos finances'],
                    ['401', 'Triomphez des défis liés à votre santé'],
                ],
            ],
            [
                'id' => 'fit-faith', 'day' => 'Dernier vendredi du mois', 'day_short' => 'F&F', 'time' => '19h30 – 22h00',
                'theme' => 'Fit & Faith',
                'title' => 'Réussir avec Dieu dans sa santé et son hygiène corporelle',
                'subtitle' => 'Santé & Hygiène corporelle',
                'description' => 'Prenez soin de votre corps, temple du Saint-Esprit : nutrition, diététique et remise en forme selon la sagesse de Dieu. Tous les derniers vendredis du mois.',
                'color' => '#1e3a8a', 'color_dark' => '#14275f',
                'gradient' => 'linear-gradient(135deg, #0a1533, #14275f, #1e3a8a)', 'badge_accent' => $gold,
                'levels' => [
                    ['001', 'Nutrition'],
                    ['101', 'Diététique divine'],
                    ['201', 'Fitness'],
                ],
            ],
        ];

        foreach ($formations as $order => $f) {
            $levels = $f['levels'];
            unset($f['levels']);
            $f['sort_order'] = $order;

            $formation = Formation::create($f);

            foreach ($levels as $i => [$code, $label]) {
                $formation->levels()->create(['code' => $code, 'label' => $label, 'sort_order' => $i]);
            }
        }

        $videos = [
            'lundi' => [
                ['Garantissez votre vie éternelle — le fondement du salut', '1h 04min', 1320, '12 mai 2026'],
                ['Restaurez votre royauté en Christ', '1h 09min', 1045, '19 mai 2026'],
                ['Grandissez et devenez spirituellement fort', '1h 15min', 934, '26 mai 2026'],
                ['Enclenchez votre prospérité à tous égards', '1h 02min', 878, '2 juin 2026'],
            ],
            'mardi' => [
                ['Les lois spirituelles du Travail', '1h 12min', 1240, '15 mai 2026'],
                ['Trouvez votre voie — Identifier votre appel', '58min', 987, '22 mai 2026'],
                ["Intrapreneurs — La recherche d'emploi selon Dieu", '1h 05min', 756, '29 mai 2026'],
                ['Entrepreneurs — Créer la richesse avec intégrité', '1h 20min', 892, '5 juin 2026'],
            ],
            'mercredi' => [
                ['Single meet up — faire le bon choix', '1h 08min', 1543, '13 mai 2026'],
                ['Me & You Meet — cheminement et fiançailles', '1h 15min', 1234, '20 mai 2026'],
                ["Mariage inébranlable — les secrets d'un mariage réussi", '1h 22min', 876, '27 mai 2026'],
                ['Parents 2.0 — Élever ses enfants selon la Parole', '1h 10min', 654, '3 juin 2026'],
            ],
            'jeudi' => [
                ['Vaincre la pauvreté — Les racines spirituelles', '1h 18min', 2100, '8 mai 2026'],
                ['Les lois spirituelles de la transformation financière', '1h 10min', 1876, '15 mai 2026'],
                ["Mettez de l'ordre dans vos finances personnelles", '55min', 1543, '22 mai 2026'],
                ['Manifester les 3 niveaux bibliques de la richesse', '1h 30min', 1987, '29 mai 2026'],
            ],
            'vendredi' => [
                ['Les armes de notre combat — 2 Cor 10:4', '1h 35min', 2345, '9 mai 2026'],
                ['Prière de délivrance — Session collective', '2h 10min', 1876, '16 mai 2026'],
                ['Triompher sur ses ennemis spirituels', '1h 45min', 2102, '23 mai 2026'],
            ],
        ];

        foreach ($videos as $formationId => $list) {
            foreach ($list as [$title, $duration, $views, $date]) {
                Video::create([
                    'formation_id' => $formationId,
                    'title' => $title, 'duration' => $duration, 'views' => $views, 'date' => $date, 'url' => '#',
                ]);
            }
        }

        $publications = [
            'lundi' => [
                ['La maturité spirituelle, un choix quotidien', "Hébreux 5:14 — «La nourriture solide est pour les hommes faits, pour ceux dont le jugement est exercé par l'usage à discerner ce qui est bien et ce qui est mal.» Grandir en Christ se cultive jour après jour.", 'Rehoboth', '3 juin 2026', 'article', 142],
            ],
            'mardi' => [
                ['Dieu est votre premier employeur', 'Proverbes 22:29 — «Vois-tu un homme habile dans son travail? Il se présentera devant les rois.» Avant de chercher un emploi, positionnez-vous devant votre Créateur.', 'Rehoboth', '1 juin 2026', 'article', 87],
                ['Annonce — Session entrepreneurs samedi', "Session bonus sur la création d'entreprise le samedi 20 juin de 9h à 12h. Inscription obligatoire.", 'Admin', '8 juin 2026', 'annonce', 45],
            ],
            'mercredi' => [
                ['7 habitudes des couples qui durent', 'Prières communes, respect mutuel, pardon rapide... Ce sont les pratiques communes des couples qui traversent les épreuves avec la grâce de Dieu.', 'Rehoboth', '4 juin 2026', 'article', 178],
            ],
            'jeudi' => [
                ['La dîme: investissement ou obligation?', "Malachie 3:10 — «Je déverserai sur vous une bénédiction telle qu'il n'y aura pas assez de place pour la recevoir.» La dîme est un acte de foi, pas une obligation légale.", 'Rehoboth', '2 juin 2026', 'article', 156],
                ['Sortir de l\'endettement, pas à pas', "Établir un budget, distinguer besoins et envies, rembourser la plus petite dette d'abord : des principes simples et bibliques pour retrouver la liberté financière.", 'Rehoboth', '7 juin 2026', 'article', 203],
            ],
            'vendredi' => [
                ['Prière du vendredi — Combat collectif', 'Père, nous nous positionnons comme un rempart pour notre nation, nos familles, nos finances. Par le sang de Jésus, toute œuvre des ténèbres est détruite maintenant. Amen.', 'Équipe de prière', '6 juin 2026', 'prière', 445],
            ],
        ];

        foreach ($publications as $formationId => $list) {
            foreach ($list as [$title, $content, $author, $date, $type, $likes]) {
                Publication::create([
                    'formation_id' => $formationId,
                    'title' => $title, 'content' => $content, 'author' => $author,
                    'date' => $date, 'type' => $type, 'likes' => $likes,
                ]);
            }
        }

        $registrations = [
            ['Dossou', 'Marielle', 'marielle.dossou@gmail.com', '+229 01 97 12 34 56', 'lundi', 'ICC Akpakpa', '2026-05-18', true],
            ['Houngbédji', 'Jean', 'jean.houngbedji@outlook.com', '+229 01 96 45 78 90', 'jeudi', 'ICC Akpakpa', '2026-05-20', false],
            ['Aïhou', 'Grâce', 'grace.aihou@yahoo.fr', '', 'mercredi', '', '2026-05-22', true],
            ['Gbaguidi', 'David', 'david.gbaguidi@gmail.com', '+229 01 95 11 22 33', 'vendredi', 'ICC Akpakpa', '2026-05-25', false],
            ['Sènou', 'Esther', 'esther.senou@gmail.com', '+229 01 90 22 33 44', 'mardi', 'Église de la Grâce, Cotonou', '2026-05-28', true],
            ['Adjovi', 'Samuel', 'samuel.adjovi@gmail.com', '+229 01 94 55 66 77', 'jeudi', '', '2026-06-01', false],
            ['Zinsou', 'Ruth', 'ruth.zinsou@gmail.com', '+229 01 67 33 44 55', 'lundi', 'ICC Akpakpa', '2026-06-03', false],
            ['Kpadonou', 'Paul', 'paul.kpadonou@gmail.com', '+229 01 69 11 22 33', 'vendredi', 'ICC Akpakpa', '2026-06-05', true],
        ];

        foreach ($registrations as [$nom, $prenom, $email, $tel, $fid, $eglise, $date, $badge]) {
            Registration::create([
                'nom' => $nom, 'prenom' => $prenom, 'email' => $email,
                'telephone' => $tel ?: null, 'formation_id' => $fid,
                'eglise' => $eglise ?: null, 'date' => $date, 'badge_downloaded' => $badge,
            ]);
        }
    }
}
