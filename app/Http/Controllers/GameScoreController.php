<?php

namespace App\Http\Controllers;

use App\Models\GameScore;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class GameScoreController extends Controller
{
    protected const MODES = ['gradual', 'fast'];

    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'score' => ['required', 'integer', 'min:0', 'max:999999'],
            'survival_seconds' => ['required', 'integer', 'min:0', 'max:999999'],
            'mode' => ['nullable', 'in:gradual,fast'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $validated = $validator->validated();
        $sessionId = $request->session()->getId();
        $user = $request->user();
        $mode = in_array($validated['mode'] ?? 'gradual', self::MODES, true)
            ? (string) ($validated['mode'] ?? 'gradual')
            : 'gradual';

        GameScore::create([
            'user_id' => $user?->id,
            'session_id' => $sessionId,
            'score' => (int) $validated['score'],
            'survival_seconds' => (int) $validated['survival_seconds'],
            'mode' => $mode,
            'meta' => [
                'captured_food_items' => (int) $validated['score'],
                'mode' => $mode,
            ],
        ]);

        $personalBestByMode = $this->collectPersonalBestByMode($user?->id, $sessionId);
        $globalBestByMode = $this->collectGlobalBestByMode();

        return response()->json([
            'message' => 'Rezultats saglabats.',
            'mode' => $mode,
            'personal_best' => (int) ($personalBestByMode[$mode] ?? 0),
            'global_best' => (int) ($globalBestByMode[$mode] ?? 0),
            'personal_best_by_mode' => $personalBestByMode,
            'global_best_by_mode' => $globalBestByMode,
        ]);
    }

    protected function collectPersonalBestByMode(?int $userId, string $sessionId): array
    {
        $scores = [];

        foreach (self::MODES as $mode) {
            $scores[$mode] = (int) GameScore::query()
                ->where('mode', $mode)
                ->when(
                    $userId,
                    fn ($query) => $query->where('user_id', $userId),
                    fn ($query) => $query->where('session_id', $sessionId)
                )
                ->max('score');
        }

        return $scores;
    }

    protected function collectGlobalBestByMode(): array
    {
        $scores = [];

        foreach (self::MODES as $mode) {
            $scores[$mode] = (int) GameScore::query()
                ->where('mode', $mode)
                ->max('score');
        }

        return $scores;
    }
}

