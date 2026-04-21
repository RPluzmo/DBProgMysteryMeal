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
            ['email' => 'admin@mysterymeal.test'],
            [
                'name' => 'Admin',
                'password' => 'password123',
                'role' => User::ROLE_ADMIN,
                'is_active' => true,
            ]
        );

        CustomRecipe::query()->updateOrCreate(
            ['title' => 'Krēmīgie makaroni ar sieru'],
            [
                'created_by_session_id' => 'seed',
                'description' => 'Vienkārša un ātra recepte, kas labi strādā mācību projektam.',
                'cook_minutes' => 20,
                'difficulty' => 'Viegli',
                'image_url' => 'https://images.unsplash.com/photo-1543332164-6e82f355badc?auto=format&fit=crop&w=1200&q=80',
                'ingredients' => ['Makaroni', 'Siers', 'Piens', 'Sviests', 'Sāls', 'Pipari'],
                'steps' => [
                    'Uzvāri makaronus līdz gatavībai.',
                    'Katlā izkausē sviestu un pievieno pienu.',
                    'Iemaisi sarīvētu sieru līdz izveidojas krēmīga mērce.',
                    'Pievieno makaronus, sāli un piparus.',
                ],
                'tips' => [
                    'Var pievienot vistas gabaliņus papildus proteīnam.',
                    'Ja mērce ir pārāk bieza, pievieno nedaudz vairāk piena.',
                ],
            ]
        );

        CustomRecipe::query()->updateOrCreate(
            ['title' => 'Vistas pannas sautējums'],
            [
                'created_by_session_id' => 'seed',
                'description' => 'Silts un sātīgs ēdiens ar viegli pielāgojamām sastāvdaļām.',
                'cook_minutes' => 35,
                'difficulty' => 'Vidēji',
                'image_url' => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?auto=format&fit=crop&w=1200&q=80',
                'ingredients' => ['Vista', 'Sīpols', 'Ķiploks', 'Tomāti', 'Paprika', 'Sāls', 'Pipari'],
                'steps' => [
                    'Apcep vistu līdz zeltainai krāsai.',
                    'Pievieno sīpolu, ķiploku un papriku.',
                    'Iemaisi tomātus un sautē 15 minūtes.',
                    'Pagaršo ar sāli un pipariem.',
                ],
                'tips' => [
                    'Labi sader ar rīsiem vai kartupeļiem.',
                ],
            ]
        );

        CustomRecipe::query()->updateOrCreate(
            ['title' => 'Omlete ar sieru un tomātiem'],
            [
                'created_by_session_id' => 'seed',
                'description' => 'Ātras brokastis vai vieglas vakariņas.',
                'cook_minutes' => 10,
                'difficulty' => 'Viegli',
                'image_url' => 'https://images.unsplash.com/photo-1510693206972-df098062cb71?auto=format&fit=crop&w=1200&q=80',
                'ingredients' => ['Olas', 'Siers', 'Tomāti', 'Piens', 'Sāls', 'Pipari'],
                'steps' => [
                    'Sakul olas ar pienu, sāli un pipariem.',
                    'Pannā ielej olu masu.',
                    'Pievieno sieru un tomātus.',
                    'Cep līdz omlete ir gatava.',
                ],
                'tips' => [
                    'Virsū var uzkaisīt zaļumus.',
                ],
            ]
        );
    }
}
