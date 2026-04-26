<?php

namespace App\Services;

use Illuminate\Support\Str;

class IngredientNormalizer
{
protected array $aliases = [
    // Piena produkti
    'piens' => 'milk',
    'siers' => 'cheese',
    'čedars' => 'cheddar',
    'chedars' => 'cheddar',
    'sviests' => 'butter',
    'krējums' => 'sour cream',
    'krejums' => 'sour cream',
    'saldais krējums' => 'cream',
    'saldais krejums' => 'cream',
    'jogurts' => 'yogurt',
    'biezpiens' => 'cottage cheese',
    'krēmsiers' => 'cream cheese',
    'kremsiers' => 'cream cheese',
    'filadelfijas siers' => 'cream cheese',
    'philadelphia' => 'cream cheese',

    // Gaļa un Zivis
    'vista' => 'chicken',
    'vistas fileja' => 'chicken breast',
    'vistas stilbiņi' => 'chicken drumsticks',
    'vistas stilbini' => 'chicken drumsticks',
    'bekons' => 'bacon',
    'desa' => 'sausage',
    'desas' => 'sausage',
    'šķiņķis' => 'ham',
    'skinkis' => 'ham',
    'zivs' => 'fish',
    'lasis' => 'salmon',
    'tuncis' => 'tuna',

    // Olas
    'ola' => 'egg',
    'olas' => 'egg',

    // Dārzeņi
    'tomāts' => 'tomato',
    'tomats' => 'tomato',
    'tomāti' => 'tomato',
    'tomati' => 'tomato',
    'sīpols' => 'onion',
    'sipols' => 'onion',
    'sīpoli' => 'onion',
    'sipoli' => 'onion',
    'sarkanais sīpols' => 'red onion',
    'sarkanais sipols' => 'red onion',
    'ķiploks' => 'garlic',
    'kiploks' => 'garlic',
    'kipoloks' => 'garlic',
    'kartupelis' => 'potato',
    'kartupeli' => 'potato',
    'kartupeļi' => 'potato',
    'frī kartupeļi' => 'frozen fries',
    'fri kartupeli' => 'frozen fries',
    'gurķis' => 'cucumber',
    'gurkis' => 'cucumber',
    'gurķi' => 'cucumber',
    'gurki' => 'cucumber',
    'burkāns' => 'carrot',
    'burkans' => 'carrot',
    'burkāni' => 'carrot',
    'burkani' => 'carrot',
    'paprika' => 'bell pepper',
    'paprikas' => 'bell pepper',
    'salāti' => 'lettuce',
    'salati' => 'lettuce',
    'salāts' => 'lettuce',
    'salats' => 'lettuce',
    'spināti' => 'spinach',
    'spinati' => 'spinach',
    'brokoļi' => 'broccoli',
    'brokoli' => 'broccoli',
    'kukurūza' => 'corn',
    'kukuruza' => 'corn',
    'zirņi' => 'peas',
    'zirni' => 'peas',
    'zirnīši' => 'peas',
    'zirnisi' => 'peas',
    'saldēti dārzeņi' => 'frozen vegetables',
    'saldeti darzeni' => 'frozen vegetables',
    'saldēts maisījums' => 'frozen vegetables',
    'saldets maisijums' => 'frozen vegetables',
    
    // Pākšaugi un sēnes
    'pupiņas' => 'beans',
    'pupinas' => 'beans',
    'sarkanās pupiņas' => 'kidney beans',
    'sarkanas pupinas' => 'kidney beans',
    'melnās pupiņas' => 'black beans',
    'melnas pupinas' => 'black beans',
    'turku zirņi' => 'chickpeas',
    'turku zirni' => 'chickpeas',
    'lēcas' => 'lentils',
    'lecas' => 'lentils',
    'lenses' => 'lentils',
    'sēnes' => 'mushroom',
    'senes' => 'mushroom',
    'šampinjoni' => 'mushroom',
    'sampinjoni' => 'mushroom',

    // Augļi un ogas
    'banāns' => 'banana',
    'banans' => 'banana',
    'banāni' => 'banana',
    'banani' => 'banana',
    'ābols' => 'apple',
    'abols' => 'apple',
    'āboli' => 'apple',
    'aboli' => 'apple',
    'zemene' => 'strawberry',
    'zemenes' => 'strawberry',
    'citrons' => 'lemon',
    'citroni' => 'lemon',
    'laims' => 'lime',
    'avokado' => 'avocado',
    'saldētas ogas' => 'frozen berries',
    'saldetas ogas' => 'frozen berries',

    // Miltu produkti un graudaugi
    'makaroni' => 'pasta',
    'spageti' => 'spaghetti',
    'nūdeles' => 'noodles',
    'nudeles' => 'noodles',
    'ātri pagatavojamās nūdeles' => 'instant noodles',
    'atri pagatavojamas nudeles' => 'instant noodles',
    'ramen' => 'ramen',
    'milti' => 'flour',
    'rīsi' => 'rice',
    'risi' => 'rice',
    'jasmīnu rīsi' => 'jasmine rice',
    'jasminu risi' => 'jasmine rice',
    'basmati rīsi' => 'basmati rice',
    'basmati risi' => 'basmati rice',
    'maize' => 'bread',
    'tostermaize' => 'bread',
    'tortilja' => 'tortilla',
    'tortiljas' => 'tortilla',
    'lavašs' => 'lavash',
    'lavass' => 'lavash',
    'auzu pārslas' => 'oats',
    'auzu parslas' => 'oats',
    'griķi' => 'buckwheat',
    'griki' => 'buckwheat',
    'picas pamatne' => 'pizza base',
    'picas mīkla' => 'pizza dough',
    'picas mikla' => 'pizza dough',

    // Garšvielas un mērces
    'tomātu mērce' => 'tomato sauce',
    'tomatu merce' => 'tomato sauce',
    'kečups' => 'ketchup',
    'kecups' => 'ketchup',
    'majonēze' => 'mayonnaise',
    'majonaze' => 'mayonnaise',
    'sinepes' => 'mustard',
    'sojas mērce' => 'soy sauce',
    'sojas merce' => 'soy sauce',
    'pesto' => 'pesto',
    'etiķis' => 'vinegar',
    'etikis' => 'vinegar',
    'eļļa' => 'oil',
    'ella' => 'oil',
    'olīveļļa' => 'olive oil',
    'olivella' => 'olive oil',
    'saulespuķu eļļa' => 'sunflower oil',
    'saulespuku ella' => 'sunflower oil',
    'sāls' => 'salt',
    'sals' => 'salt',
    'pipari' => 'black pepper',
    'melnie pipari' => 'black pepper',
    'ķiploku pulveris' => 'garlic powder',
    'kiploku pulveris' => 'garlic powder',
    'čili' => 'chili',
    'cili' => 'chili',
    'čili pārslas' => 'chili flakes',
    'cili parslas' => 'chili flakes',
    'paprikas pulveris' => 'paprika powder',
    'kanēlis' => 'cinnamon',
    'kanelis' => 'cinnamon',
    'vaniļa' => 'vanilla',
    'vanila' => 'vanilla',

    // Cits
    'cukurs' => 'sugar',
    'brūnais cukurs' => 'brown sugar',
    'brunais cukurs' => 'brown sugar',
    'medus' => 'honey',
    'zemesriekstu sviests' => 'peanut butter',
    'nutella' => 'nutella'
];

    public function parse(?string $rawIngredients): array
    {
        $parts = preg_split('/[,;\n]+/', (string) $rawIngredients) ?: [];
        $normalized = array_map(fn (string $item) => $this->normalize($item), $parts);
        $filtered = array_filter($normalized);

        return array_values(array_unique($filtered));
    }

    public function normalize(string $ingredient): string
    {
        $value = Str::of($ingredient)
            ->lower()
            ->ascii()
            ->replaceMatches('/[^a-z0-9\s]/', ' ')
            ->squish()
            ->value();

        if ($value === '') {
            return '';
        }

        return $this->aliases[$value] ?? $value;
    }

    public function ingredientCatalog(): array
    {
        $groups = [
            'dairy' => [
                'key' => 'dairy',
                'label' => 'Piena produkti',
                'emoji' => '🥛',
                'color' => '#efe8ff',
                'accent' => '#5c2ec0',
                'items' => [],
            ],
            'protein' => [
                'key' => 'protein',
                'label' => 'Olbaltumvielas',
                'emoji' => '🍗',
                'color' => '#ffe9f3',
                'accent' => '#b23873',
                'items' => [],
            ],
            'vegetables' => [
                'key' => 'vegetables',
                'label' => 'Dārzeņi',
                'emoji' => '🥦',
                'color' => '#ebfaef',
                'accent' => '#1f7d3f',
                'items' => [],
            ],
            'fruits' => [
                'key' => 'fruits',
                'label' => 'Augļi un ogas',
                'emoji' => '🍓',
                'color' => '#fff4dd',
                'accent' => '#b6720f',
                'items' => [],
            ],
            'grains' => [
                'key' => 'grains',
                'label' => 'Graudaugi un miltu produkti',
                'emoji' => '🍝',
                'color' => '#e8f6ff',
                'accent' => '#2562a5',
                'items' => [],
            ],
            'sauces' => [
                'key' => 'sauces',
                'label' => 'Garšvielas un mērces',
                'emoji' => '🧂',
                'color' => '#fff0f0',
                'accent' => '#a83a3a',
                'items' => [],
            ],
            'other' => [
                'key' => 'other',
                'label' => 'Cits',
                'emoji' => '🍽️',
                'color' => '#f0f0f0',
                'accent' => '#4f4f4f',
                'items' => [],
            ],
        ];

        foreach ($this->supportedCanonicalIngredients() as $canonical) {
            $groupKey = $this->groupForCanonical($canonical);

            if (! isset($groups[$groupKey])) {
                $groupKey = 'other';
            }

            $groups[$groupKey]['items'][] = [
                'label' => $this->labelForCanonical($canonical),
                'normalized' => $canonical,
                'emoji' => $this->emojiForCanonical($canonical),
            ];
        }

        foreach ($groups as $key => $group) {
            usort($group['items'], fn (array $a, array $b) => strcasecmp($a['label'], $b['label']));
            $groups[$key] = $group;
        }

        return array_values(array_filter($groups, fn (array $group) => $group['items'] !== []));
    }

    public function supportedCanonicalIngredients(): array
    {
        $values = array_values($this->aliases);
        $normalized = array_map(fn (string $value) => $this->normalize($value), $values);
        $filtered = array_values(array_filter($normalized));
        $unique = array_values(array_unique($filtered));
        sort($unique);

        return $unique;
    }

    protected function groupForCanonical(string $canonical): string
    {
        $groupMap = [
            'dairy' => ['milk', 'cheese', 'cheddar', 'butter', 'sour cream', 'cream', 'yogurt', 'cottage cheese', 'cream cheese'],
            'protein' => ['chicken', 'chicken breast', 'chicken drumsticks', 'bacon', 'sausage', 'ham', 'fish', 'salmon', 'tuna', 'egg', 'beans', 'kidney beans', 'black beans', 'chickpeas', 'lentils'],
            'vegetables' => ['tomato', 'onion', 'red onion', 'garlic', 'potato', 'frozen fries', 'cucumber', 'carrot', 'bell pepper', 'lettuce', 'spinach', 'broccoli', 'corn', 'peas', 'frozen vegetables', 'mushroom'],
            'fruits' => ['banana', 'apple', 'strawberry', 'lemon', 'lime', 'avocado', 'frozen berries'],
            'grains' => ['pasta', 'spaghetti', 'noodles', 'instant noodles', 'ramen', 'flour', 'rice', 'jasmine rice', 'basmati rice', 'bread', 'tortilla', 'lavash', 'oats', 'buckwheat', 'pizza base', 'pizza dough'],
            'sauces' => ['tomato sauce', 'ketchup', 'mayonnaise', 'mustard', 'soy sauce', 'pesto', 'vinegar', 'oil', 'olive oil', 'sunflower oil', 'salt', 'black pepper', 'garlic powder', 'chili', 'chili flakes', 'paprika powder', 'cinnamon', 'vanilla'],
            'other' => ['sugar', 'brown sugar', 'honey', 'peanut butter', 'nutella'],
        ];

        foreach ($groupMap as $group => $items) {
            if (in_array($canonical, $items, true)) {
                return $group;
            }
        }

        return 'other';
    }

    protected function labelForCanonical(string $canonical): string
    {
        $labels = [
            'milk' => 'Piens',
            'cheese' => 'Siers',
            'cheddar' => 'Čedara siers',
            'butter' => 'Sviests',
            'sour cream' => 'Krējums',
            'cream' => 'Saldais krējums',
            'yogurt' => 'Jogurts',
            'cottage cheese' => 'Biezpiens',
            'chicken' => 'Vista',
            'chicken breast' => 'Vistas fileja',
            'chicken drumsticks' => 'Vistas stilbiņi',
            'bacon' => 'Bekons',
            'sausage' => 'Desa',
            'ham' => 'Sķinķis',
            'fish' => 'Zivs',
            'salmon' => 'Lasis',
            'tuna' => 'Tuncis',
            'egg' => 'Olas',
            'tomato' => 'Tomāti',
            'onion' => 'Sīpols',
            'red onion' => 'Sarkanais sīpols',
            'garlic' => 'Ķiploks',
            'potato' => 'Kartupeļi',
            'frozen fries' => 'FrĪ kartupeļi',
            'cucumber' => 'Gurķi',
            'carrot' => 'Burkāni',
            'bell pepper' => 'Paprika',
            'lettuce' => 'Salāti',
            'spinach' => 'Spināti',
            'broccoli' => 'Brokoļi',
            'corn' => 'Kukurūza',
            'peas' => 'Zirņi',
            'frozen vegetables' => 'Saldēti dārzeņi',
            'beans' => 'Pupiņas',
            'kidney beans' => 'Sarkanās pupiņas',
            'black beans' => 'Melnās pupiņas',
            'chickpeas' => 'Turku zirņi',
            'mushroom' => 'Šampinjoni',
            'banana' => 'Banāni',
            'apple' => 'Āboli',
            'strawberry' => 'Zemenes',
            'lemon' => 'Citroni',
            'lime' => 'Laims',
            'avocado' => 'Avokādo',
            'frozen berries' => 'Saldētas ogas',
            'pasta' => 'Makaroni',
            'spaghetti' => 'Spagetī (garie) makaroni',
            'noodles' => 'Nūdeles',
            'instant noodles' => 'Roltons..',
            'flour' => 'Milti',
            'rice' => 'Rīsi',
            'jasmine rice' => 'Jasmīnu rīsi',
            'basmati rice' => 'Basmati rīsi',
            'bread' => 'Maize',
            'tortilla' => 'Tortiljas',
            'oats' => 'Auzu pārslas',
            'buckwheat' => 'Griķi',
            'pizza base' => 'Picas pamatne',
            'pizza dough' => 'Picas mikla',
            'tomato sauce' => 'Tomātu mērce',
            'ketchup' => 'Kečups',
            'mayonnaise' => 'Majonēze',
            'mustard' => 'Sinepes',
            'soy sauce' => 'Sojas mērce',
            'pesto' => 'Pesto',
            'vinegar' => 'Etiķis',
            'oil' => 'Eļļa (kāda hz)',
            'olive oil' => 'Olīveļļa',
            'sunflower oil' => 'Saulespuķu eļļa',
            'salt' => 'Sāls',
            'black pepper' => 'Pipari',
            'garlic powder' => 'Ķiploku pulveris',
            'chili' => 'Čilī',
            'chili flakes' => 'Čilī pārslas',
            'paprika powder' => 'Paprikas pulveris',
            'cinnamon' => 'Kanēlis',
            'vanilla' => 'Vaniļa',
            'sugar' => 'Cukurs',
            'brown sugar' => 'Brūnais cukurs',
            'honey' => 'Medus',
            'peanut butter' => 'Zemesriekstu sviests',
            'nutella' => 'Nutella',
        ];

        return $labels[$canonical] ?? Str::of($canonical)->headline()->value();
    }

    protected function emojiForCanonical(string $canonical): string
    {
        $emoji = [
            'milk' => '🥛',
            'cheese' => '🧀',
            'cheddar' => '🧀',
            'butter' => '🧈',
            'sour cream' => '🥣',
            'cream' => '🥣',
            'yogurt' => '🥛',
            'cottage cheese' => '🥣',
            'cream cheese' => '🧀',
            'chicken' => '🍗',
            'chicken breast' => '🍗',
            'chicken drumsticks' => '🍗',
            'bacon' => '🥓',
            'sausage' => '🌭',
            'ham' => '🍖',
            'fish' => '🐟',
            'salmon' => '🐟',
            'tuna' => '🐟',
            'egg' => '🥚',
            'tomato' => '🍅',
            'onion' => '🧅',
            'red onion' => '🧅',
            'garlic' => '🧄',
            'potato' => '🥔',
            'frozen fries' => '🍟',
            'cucumber' => '🥒',
            'carrot' => '🥕',
            'bell pepper' => '🫑',
            'lettuce' => '🥬',
            'spinach' => '🥬',
            'broccoli' => '🥦',
            'corn' => '🌽',
            'peas' => '🫛',
            'frozen vegetables' => '🥗',
            'beans' => '🫘',
            'kidney beans' => '🫘',
            'black beans' => '🫘',
            'chickpeas' => '🫘',
            'lentils' => '🫘',
            'mushroom' => '🍄',
            'banana' => '🍌',
            'apple' => '🍎',
            'strawberry' => '🍓',
            'lemon' => '🍋',
            'lime' => '🍋',
            'avocado' => '🥑',
            'frozen berries' => '🫐',
            'pasta' => '🍝',
            'spaghetti' => '🍝',
            'noodles' => '🍜',
            'instant noodles' => '🍜',
            'ramen' => '🍜',
            'flour' => '🌾',
            'rice' => '🍚',
            'jasmine rice' => '🍚',
            'basmati rice' => '🍚',
            'bread' => '🍞',
            'tortilla' => '🌮',
            'lavash' => '🌯',
            'oats' => '🌾',
            'buckwheat' => '🌾',
            'pizza base' => '🍕',
            'pizza dough' => '🍕',
            'tomato sauce' => '🥫',
            'ketchup' => '🥫',
            'mayonnaise' => '🥫',
            'mustard' => '🥫',
            'soy sauce' => '🥫',
            'pesto' => '🥫',
            'vinegar' => '🧴',
            'oil' => '🫒',
            'olive oil' => '🫒',
            'sunflower oil' => '🌻',
            'salt' => '🧂',
            'black pepper' => '🧂',
            'garlic powder' => '🧂',
            'chili' => '🌶️',
            'chili flakes' => '🌶️',
            'paprika powder' => '🌶️',
            'cinnamon' => '🧂',
            'vanilla' => '🌼',
            'sugar' => '🍬',
            'brown sugar' => '🍬',
            'honey' => '🍯',
            'peanut butter' => '🥜',
            'nutella' => '🍫',
        ];

        return $emoji[$canonical] ?? '🍽️';
    }
}
