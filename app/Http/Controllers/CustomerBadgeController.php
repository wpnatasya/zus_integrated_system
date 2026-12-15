<?php

namespace App\Http\Controllers;

use App\Models\Badge;
use App\Models\UserBadge;
use App\Models\UserChallenge;
use Illuminate\Support\Facades\Auth;

class CustomerBadgeController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $completedChallenges = UserChallenge::where('user_id', $userId)
            ->where('status', 'completed')
            ->count();

        $badges = Badge::orderBy('required_challenges')
            ->get();

        $earnedBadgeIds = UserBadge::where('user_id', $userId)
            ->pluck('badge_id')
            ->toArray();

        // Automatically award badges when requirements are met.
        foreach ($badges as $badge) {
            if (
                $completedChallenges >= $badge->required_challenges &&
                !in_array($badge->id, $earnedBadgeIds)
            ) {
                UserBadge::create([
                    'user_id' => $userId,
                    'badge_id' => $badge->id,
                    'earned_at' => now(),
                ]);

                $earnedBadgeIds[] = $badge->id;
            }
        }

        $badges = Badge::orderBy('required_challenges')
            ->get();

        return view('customer.badges.index', compact(
            'badges',
            'earnedBadgeIds',
            'completedChallenges'
        ));
    }
}