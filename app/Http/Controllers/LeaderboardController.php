<?php

namespace App\Http\Controllers;

use App\Models\GameScore;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LeaderboardController extends Controller
{
    protected const MODES = [
        'gradual' => 'Pakāpeniskais režīms',
        'fast' => 'Ātrais režīms',
    ];

    protected const SORTS = [
        'score_desc' => 'Augstākais rezultāts',
        'score_asc' => 'Zemākais rezultāts',
        'time_asc' => 'Mazākais izdzīvošanas laiks',
        'time_desc' => 'Ilgākais izdzīvošanas laiks',
    ];

    public function __invoke(Request $request): View
    {
        $userQuery = trim((string) $request->query('user', ''));
        $sort = (string) $request->query('sort', 'score_desc');
        $sort = array_key_exists($sort, self::SORTS) ? $sort : 'score_desc';

        $scoresByMode = [];

        foreach (self::MODES as $mode => $modeLabel) {
            $query = GameScore::query()
                ->where('mode', $mode)
                ->with('user:id,name');

            if ($userQuery !== '') {
                $normalizedQuery = strtolower($userQuery);

                $query->where(function (Builder $builder) use ($userQuery, $normalizedQuery) {
                    $builder->whereHas('user', function (Builder $userBuilder) use ($userQuery) {
                        $userBuilder->where('name', 'like', '%' . $userQuery . '%');
                    });

                    if (str_contains($normalizedQuery, 'vies')) {
                        $builder->orWhereNull('user_id');
                    }
                });
            }

            $this->applySort($query, $sort);

            $scoresByMode[$mode] = $query
                ->latest()
                ->take(100)
                ->get();
        }

        return view('leaderboard.index', [
            'scoresByMode' => $scoresByMode,
            'modeLabels' => self::MODES,
            'sortOptions' => self::SORTS,
            'filters' => [
                'user' => $userQuery,
                'sort' => $sort,
            ],
        ]);
    }

    protected function applySort(Builder $query, string $sort): void
    {
        if ($sort === 'score_asc') {
            $query
                ->orderBy('score')
                ->orderByDesc('survival_seconds');

            return;
        }

        if ($sort === 'time_asc') {
            $query
                ->orderBy('survival_seconds')
                ->orderByDesc('score');

            return;
        }

        if ($sort === 'time_desc') {
            $query
                ->orderByDesc('survival_seconds')
                ->orderByDesc('score');

            return;
        }

        $query
            ->orderByDesc('score')
            ->orderByDesc('survival_seconds');
    }
}
