<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\PointsHistory;
use App\Models\UserChallenge;
use App\Models\UserBadge;
use App\Models\Redemption;

class CustomerDashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        // Available points balance
        $totalPoints = PointsHistory::where('user_id', $userId)
            ->sum('points');

        // Completed challenges
        $completedChallenges = UserChallenge::where('user_id', $userId)
            ->where('status', 'completed')
            ->count();

        // Badges earned
        $badgesEarned = UserBadge::where('user_id', $userId)
            ->count();

        // Rewards redeemed
        $rewardsRedeemed = Redemption::where('user_id', $userId)
            ->count();

        // Recent customer activities
        $recentActivities = PointsHistory::where('user_id', $userId)
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        return view('customer.dashboard', compact(
            'totalPoints',
            'completedChallenges',
            'badgesEarned',
            'rewardsRedeemed',
            'recentActivities'
        ));
    }
}