<?php

namespace Database\Seeders;

use App\Models\CustomRecipe;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@admin.lv'],
            [
                'name' => 'Admin',
                'password' => 'password',
                'role' => User::ROLE_ADMIN,
                'is_active' => true,
            ]
        );

        $recipes = [
            [
                'title' => 'Roltons',
                'description' => 'Kā gan bez roltoniem.',
                'cook_minutes' => 5,
                'difficulty' => 'Viegli',
                'image_url' => 'https://i.redd.it/i5ajtzdgg1gg1.jpeg',
                'ingredients' => ['Instant noodles',],
                'steps' => [
                    'Sadabū roltona paciņu.',
                    'Uzvāri ūdeni.',
                    'Izpako roltona paciņu un ieliec saturu verdošajā ūdenī.',
                    'Sadabū karoti vai dakšinu.. Labu apetīti!',
                ],
                'tips' => [
                    'Eļļu atstāj iepakojumā.',
                    'Ja ir aizķērusies kāda karote ar krējumu droši pieliec klāt!'
                ],
            ],
            [
                'title' => 'Kartupelis',
                'description' => 'Kas var būt vienkāršāks par karstu kartupeli?',
                'cook_minutes' => 20,
                'difficulty' => 'Vidēji',
                'image_url' => 'https://external-preview.redd.it/very-hot-potato-v0-NHEyZnc2bGs1Z3ZiMaGfJgspJoh_XDDB610kwfqRgbnokd2pkdKuHFh_kauI.png?format=pjpg&auto=webp&s=248b8ca5ce64be3e1ca9cb3a8189ea944b3e6e08',
                'ingredients' => ['Potato'],
                'steps' => [
                    'Sadabū kartupeli',
                    'Nomizo un ievieto katlā ar ūdeni',
                    'Pavāri uz plīts kādu labu laiciņu.',
                    'Paņem dakšiņu un ēd kartupeli.',
                ],
                'tips' => [
                    'Kartupelis ir baigi karsts',
                ],
            ],
            [
                'title' => 'Pelmeņi',
                'description' => 'Make pelmeņi not war',
                'cook_minutes' => 12,
                'difficulty' => 'Viegli',
                'image_url' => 'https://ih1.redbubble.net/image.3277393993.3891/bg,f8f8f8-flat,750x,075,f-pad,750x1000,f8f8f8.jpg',
                'ingredients' => ['Pelmeņi', 'Sour cream'],
                'steps' => [
                    'Ielej katlā ūdeni un gaidi, kamēr tas sāk burbuļot.',
                    'Izber pelmeņus verdošajā ūdenī.',
                    'AK jā! Sargi acis un rokas no karstā ūdens!',
                    'Apmaisi, citādi tie visi draudzīgi pielīmēsies pie katla.',
                    'Kad pelmeņi uzpeld augšā un izskatās padevušies dzīvē, tie ir gatavi maltītei. 😀',
                ],
                'tips' => [
                    'Ja gadās pavārīt nedaudz par ilgu, iegūsi brīnišķīgu gaļas zupu ar mīklas klučiem.',
                    'Vakardienas vārītie pelmeņi, uzcepti uz pannas, ir Michelin zvaigznes vērti.'
                ],
            ],
            [
                'title' => 'Spagetī makaroni ',
                'description' => 'Ēdiens, kuru nav iespējams uzvārīt vienai personai. Tu domā, ka paņēmi maz, bet beigās pietiek visai kāpņu telpai.',
                'cook_minutes' => 20,
                'difficulty' => 'Viegli',
                'image_url' => 'https://upload.wikimedia.org/wikipedia/commons/2/2a/Spaghetti_al_Pomodoro.JPG',
                'ingredients' => ['spaghetti', 'salt', 'ketchup', 'sausage', 'cheese'],
                'steps' => [
                    'Ielej katlā ūdeni, uzvāri un ieber sāli.',
                    'Mēģini ielikt spageti katlā. Saproti, ka tie ir par garu.',
                    'Pārlauz spageti uz pusēm (un liec itāļiem kaut kur pasaulē nobirdināt asaru).',
                    'Nokās ūdeni izlietnē, cenšoties neapdedzināt seju ar pirtij cienīgu tvaika mākoni.',
                    'Samaisi ar to, kas atrodams ledusskapī, un sauc sevi par šefpavāru.🧑‍🍳'
                ],
                'tips' => [
                    'Ja makaroni paliek pāri, nākamajā dienā tos var uzcept uz pannas ar olu. Vai arī nē, man tas ītsti nerūp.'
                ],
            ]
        ];
        

        foreach ($recipes as $recipe) {
            CustomRecipe::query()->updateOrCreate(
                ['title' => $recipe['title']],
                array_merge($recipe, [
                    'created_by_session_id' => 'seed',
                ])
            );
        }
    }
}
