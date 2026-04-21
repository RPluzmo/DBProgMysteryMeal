<?php

namespace App\Http\Controllers;

use App\Models\GameScore;
use Illuminate\View\View;

class LeaderboardController extends Controller
{
    public function __invoke(): View
    {
        $scores = GameScore::query()
            ->with('user:id,name')
            ->latest('score')
            ->latest('survival_seconds')
            ->latest()
            ->take(20)
            ->get();

        return view('leaderboard.index', [
            'scores' => $scores,
        ]);
    }
}
