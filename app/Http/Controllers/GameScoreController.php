<?php

namespace App\Http\Controllers;

use App\Models\GameScore;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class GameScoreController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'score' => ['required', 'integer', 'min:0', 'max:999999'],
            'survival_seconds' => ['required', 'integer', 'min:0', 'max:999999'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $validated = $validator->validated();
        $sessionId = $request->session()->getId();
        $user = $request->user();

        GameScore::create([
            'user_id' => $user?->id,
            'session_id' => $sessionId,
            'score' => $validated['score'],
            'survival_seconds' => $validated['survival_seconds'],
            'meta' => [
                'captured_food_items' => $validated['score'],
            ],
        ]);

        return response()->json([
            'message' => 'Rezultāts saglabāts.',
            'personal_best' => (int) GameScore::query()
                ->when(
                    $user,
                    fn ($query) => $query->where('user_id', $user->id),
                    fn ($query) => $query->where('session_id', $sessionId)
                )
                ->max('score'),
            'global_best' => (int) GameScore::query()->max('score'),
        ]);
    }
}
