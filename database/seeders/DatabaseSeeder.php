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

        $recipes = [
            [
                'title' => '5 Min Ramen Upgrade',
                'description' => 'Leta studentu recepte no instant ramen, olas un dārzeņiem.',
                'cook_minutes' => 8,
                'difficulty' => 'Viegli',
                'image_url' => 'https://images.unsplash.com/photo-1569718212165-3a8278d5f624?auto=format&fit=crop&w=1200&q=80',
                'ingredients' => ['Instant noodles', 'Egg', 'Frozen vegetables', 'Soy sauce', 'Garlic'],
                'steps' => [
                    'Uzvāri nūdeles pēc instrukcijas.',
                    'Pievieno saldēto dārzeņu maisījumu.',
                    'Ieputo olu un iemaisi zupā.',
                    'Pagaršo ar sojas mērci un ķiploku.',
                ],
                'tips' => [
                    'Ja ir siers, pievieno karoti krēmīgumam.',
                    'Var pievienot arī konservētu tunci.',
                ],
            ],
            [
                'title' => 'One Pan Chicken Rice',
                'description' => 'Viena panna, maz trauku, daudz porciju.',
                'cook_minutes' => 28,
                'difficulty' => 'Vidēji',
                'image_url' => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?auto=format&fit=crop&w=1200&q=80',
                'ingredients' => ['Chicken', 'Rice', 'Onion', 'Garlic', 'Paprika', 'Salt', 'Pepper'],
                'steps' => [
                    'Apcep vistu ar sīpolu un ķiploku.',
                    'Pievieno rīsus un īsi apgrauzdē.',
                    'Pielej ūdeni, pievieno papriku, sāli un piparus.',
                    'Sautē zem vāka līdz rīsi gatavi.',
                ],
                'tips' => [
                    'Labi glabājas ledusskapī 2 dienas.',
                ],
            ],
            [
                'title' => 'Microwave Potato Bowl',
                'description' => 'Super vienkāršs vakariņu variants ar kartupeļiem un sieru.',
                'cook_minutes' => 12,
                'difficulty' => 'Viegli',
                'image_url' => 'https://images.unsplash.com/photo-1518977676601-b53f82aba655?auto=format&fit=crop&w=1200&q=80',
                'ingredients' => ['Potato', 'Cheese', 'Sour cream', 'Salt', 'Pepper'],
                'steps' => [
                    'Sadursti kartupeļus un karsē mikroviļņu krāsnī līdz mīksti.',
                    'Pārgriez uz pusēm un pievieno rīvētu sieru.',
                    'Virsū liec krējumu, sāli un piparus.',
                ],
                'tips' => [
                    'Var pievienot pupiņas vai bekona gabaliņus.',
                ],
            ],
            [
                'title' => 'Tuna Pasta Budget Mix',
                'description' => 'Lēta un sātīga pasta ar konservētu tunci.',
                'cook_minutes' => 15,
                'difficulty' => 'Viegli',
                'image_url' => 'https://images.unsplash.com/photo-1551183053-bf91a1d81141?auto=format&fit=crop&w=1200&q=80',
                'ingredients' => ['Pasta', 'Tuna', 'Tomato sauce', 'Onion', 'Garlic'],
                'steps' => [
                    'Uzvāri pastu.',
                    'Apcep sīpolu un ķiploku, pievieno tomātu mērci.',
                    'Iemaisi tunci un gatavo 2-3 min.',
                    'Sajauc ar pastu un pasniedz.',
                ],
                'tips' => [
                    'Pievieno čili, ja gribas asāku garšu.',
                ],
            ],
            [
                'title' => 'Egg Fried Rice Leftover Style',
                'description' => 'Klasika no vakardienas rīsiem un ledusskapja atlikumiem.',
                'cook_minutes' => 10,
                'difficulty' => 'Viegli',
                'image_url' => 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?auto=format&fit=crop&w=1200&q=80',
                'ingredients' => ['Rice', 'Egg', 'Frozen vegetables', 'Soy sauce', 'Garlic'],
                'steps' => [
                    'Pannā sakarsē eļļu un īsi apcep ķiploku.',
                    'Pievieno rīsus un saldētos dārzeņus.',
                    'Iemaisi sakultu olu un sojas mērci.',
                    'Cep līdz viss karsts un vienmērīgs.',
                ],
                'tips' => [
                    'Vislabāk strādā ar iepriekš vārītiem, atdzesētiem rīsiem.',
                ],
            ],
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
