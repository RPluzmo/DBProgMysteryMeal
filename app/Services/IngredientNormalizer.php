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
    'kipoloks' => 'garlic', // Atstāta tava oriģinālā pārrakstīšanās kļūda, ja lietotāji tā mēdz rakstīt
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
}
