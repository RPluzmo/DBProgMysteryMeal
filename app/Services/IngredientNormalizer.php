<?php

namespace App\Services;

use Illuminate\Support\Str;

class IngredientNormalizer
{
    protected array $aliases = [
        'piens' => 'milk',
        'siers' => 'cheese',
        'makaroni' => 'pasta',
        'vista' => 'chicken',
        'vistas fileja' => 'chicken breast',
        'ola' => 'egg',
        'olas' => 'egg',
        'tomats' => 'tomato',
        'tomati' => 'tomato',
        'sipols' => 'onion',
        'sipoli' => 'onion',
        'kiploks' => 'garlic',
        'kipoloks' => 'garlic',
        'sviests' => 'butter',
        'milti' => 'flour',
        'cukurs' => 'sugar',
        'sals' => 'salt',
        'pipari' => 'pepper',
        'risi' => 'rice',
        'maize' => 'bread',
        'krejums' => 'cream',
        'kartupeli' => 'potato',
        'kartupelis' => 'potato',
        'gurkis' => 'cucumber',
        'gurki' => 'cucumber',
        'burkans' => 'carrot',
        'burkani' => 'carrot',
        'paprika' => 'bell pepper',
        'paprikas' => 'bell pepper',
        'salati' => 'lettuce',
        'salats' => 'lettuce',
        'bekons' => 'bacon',
        'desa' => 'sausage',
        'desas' => 'sausage',
        'zivs' => 'fish',
        'lasis' => 'salmon',
        'tuncis' => 'tuna',
        'beans' => 'beans',
        'pupinas' => 'beans',
        'jogurts' => 'yogurt',
        'medus' => 'honey',
        'banans' => 'banana',
        'banani' => 'banana',
        'abols' => 'apple',
        'aboli' => 'apple',
        'zemenes' => 'strawberry',
        'brokoli' => 'broccoli',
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
