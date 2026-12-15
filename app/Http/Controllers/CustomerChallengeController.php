<?php

namespace App\Http\Controllers;

use App\Models\Challenge;
use App\Models\UserChallenge;
use Illuminate\Support\Facades\Auth;

class CustomerChallengeController extends Controller
{
    public function index()
    {
        $challenges = Challenge::where('is_active', true)
            ->where(function ($query) {
                $query->whereNull('start_date')
                    ->orWhereDate('start_date', '<=', now());
            })
            ->where(function ($query) {
                $query->whereNull('end_date')
                    ->orWhereDate('end_date', '>=', now());
            })
            ->with(['userChallenges' => function ($query) {
                $query->where('user_id', Auth::id());
            }])
            ->latest()
            ->get();

        return view('customer.challenges.index', compact('challenges'));
    }

    public function join(Challenge $challenge)
    {
        if (!$challenge->is_active) {
            return back()->with('error', 'This challenge is no longer available.');
        }

        UserChallenge::firstOrCreate(
            [
                'user_id' => Auth::id(),
                'challenge_id' => $challenge->id,
            ],
            [
                'progress' => 0,
                'status' => 'in_progress',
                'started_at' => now(),
            ]
        );

        return redirect()
            ->route('customer.challenges.index')
            ->with('success', 'You have successfully joined the challenge!');
    }
}