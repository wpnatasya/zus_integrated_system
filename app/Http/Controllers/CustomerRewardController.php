<?php

namespace App\Http\Controllers;

use App\Models\Reward;
use App\Models\Redemption;
use App\Models\PointsHistory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CustomerRewardController extends Controller
{
    public function index()
    {
        $rewards = Reward::where('is_active', true)
            ->where('stock', '>', 0)
            ->orderBy('points_required')
            ->get();

        $totalPoints = PointsHistory::where('user_id', Auth::id())
            ->sum('points');

        return view('customer.rewards.index', compact(
            'rewards',
            'totalPoints'
        ));
    }

    public function redeem(Reward $reward)
    {
        try {
            DB::transaction(function () use ($reward) {

                $customerId = Auth::id();

                $lockedReward = Reward::whereKey($reward->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if (!$lockedReward->is_active || $lockedReward->stock < 1) {
                    throw new \Exception('This reward is currently unavailable.');
                }

                $totalPoints = PointsHistory::where('user_id', $customerId)
                    ->sum('points');

                if ($totalPoints < $lockedReward->points_required) {
                    throw new \Exception('You do not have enough points to redeem this reward.');
                }

                $redemption = Redemption::create([
                    'user_id' => $customerId,
                    'reward_id' => $lockedReward->id,
                    'points_spent' => $lockedReward->points_required,
                    'redemption_code' => 'ZUS-' . strtoupper(Str::random(10)),
                    'status' => 'pending',
                    'redeemed_at' => now(),
                ]);

                PointsHistory::create([
                    'user_id' => $customerId,
                    'points' => -$lockedReward->points_required,
                    'type' => 'redeemed',
                    'description' => 'Redeemed reward: ' . $lockedReward->reward_name,
                    'transaction_date' => now(),
                ]);

                $lockedReward->decrement('stock');
            });

        } catch (\Exception $exception) {
            return back()->with('error', $exception->getMessage());
        }

        return redirect()
            ->route('customer.rewards.history')
            ->with('success', 'Reward redeemed successfully!');
    }

    public function history()
    {
        $redemptions = Redemption::where('user_id', Auth::id())
            ->with('reward')
            ->latest('redeemed_at')
            ->paginate(10);

        return view('customer.rewards.history', compact('redemptions'));
    }
}
