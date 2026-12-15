<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class CustomerLeaderboardController extends Controller
{
    public function index()
    {
        $leaderboard = User::where('role', 'customer')
            ->withSum([
                'pointsHistory as total_points' => function ($query) {
                    $query->where('points', '>', 0);
                }
            ], 'points')
            ->withCount([
                'userChallenges as completed_challenges' => function ($query) {
                    $query->where('status', 'completed');
                }
            ])
            ->orderByRaw('COALESCE(total_points, 0) DESC')
            ->orderByDesc('completed_challenges')
            ->orderBy('id')
            ->get();

        $leaderboard->each(function ($customer, $index) {
            $customer->rank = $index + 1;
            $customer->total_points = $customer->total_points ?? 0;
        });

        $currentCustomer = $leaderboard->firstWhere(
            'id',
            Auth::id()
        );

        $topThree = $leaderboard->take(3);

        return view('customer.leaderboard.index', compact(
            'leaderboard',
            'currentCustomer',
            'topThree'
        ));
    }
}