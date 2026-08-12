<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\GameRating;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GameRatingController extends Controller
{
    public function store(Request $request, $gameId)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'nullable|string',
        ]);

        GameRating::updateOrCreate(
            [
                'game_id' => $gameId,
                'customer_id' => Auth::id(),
            ],
            [
                'rating' => $request->rating,
                'review' => $request->review,
            ]
        );

        return back()->with('success', 'Terima kasih sudah memberi rating!');
    }

    public function reviewList()
{
    $games = Game::with(['ratings.user'])->get();

    return view('admin.review', compact('games'));
}

}
