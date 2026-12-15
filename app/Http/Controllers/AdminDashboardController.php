<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Outlet;
use App\Models\Transaction;
use App\Models\Challenge;
use App\Models\MaintenanceRequest;
use App\Models\Redemption;
use App\Models\Product;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Customer statistics
        $totalCustomers = User::where('role', 'customer')
            ->count();

        // Outlet statistics
        $totalOutlets = Outlet::count();

        // Sales statistics
        $totalSales = Transaction::sum('total_amount');

        $totalTransactions = Transaction::count();

        $totalPointsAwarded = Transaction::sum('points_earned');

        // Gamification statistics
        $activeChallenges = Challenge::where('is_active', true)
            ->where(function ($query) {
                $query->whereNull('start_date')
                    ->orWhereDate('start_date', '<=', today());
            })
            ->where(function ($query) {
                $query->whereNull('end_date')
                    ->orWhereDate('end_date', '>=', today());
            })
            ->count();

        $totalRedemptions = Redemption::count();

        $totalProducts = Product::count();

        // Historical maintenance statistics
        // Include both archived and non-archived reports

        $totalMaintenance = MaintenanceRequest::withTrashed()
            ->count();

        $pendingMaintenance = MaintenanceRequest::withTrashed()
            ->where('status', 'pending')
            ->count();

        $approvedMaintenance = MaintenanceRequest::withTrashed()
            ->where('status', 'approved')
            ->count();

        $inProgressMaintenance = MaintenanceRequest::withTrashed()
            ->where('status', 'in_progress')
            ->count();

        $resolvedMaintenance = MaintenanceRequest::withTrashed()
            ->where('status', 'resolved')
            ->count();

        // Monthly sales chart
        $monthlySales = Transaction::selectRaw(
            'YEAR(transaction_date) as year,
             MONTH(transaction_date) as month,
             SUM(total_amount) as total'
        )
            ->groupByRaw(
                'YEAR(transaction_date), MONTH(transaction_date)'
            )
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        // Recent transactions
        $recentTransactions = Transaction::with([
            'user',
            'outlet'
        ])
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        // Recent maintenance requests
        // Exclude archived reports from the management list

        $recentMaintenance = MaintenanceRequest::with([
            'outlet',
            'category',
            'user'
        ])
            ->orderByDesc('submitted_at')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalCustomers',
            'totalOutlets',
            'totalSales',
            'totalTransactions',
            'totalPointsAwarded',
            'activeChallenges',
            'totalRedemptions',
            'totalProducts',
            'totalMaintenance',
            'pendingMaintenance',
            'approvedMaintenance',
            'inProgressMaintenance',
            'resolvedMaintenance',
            'monthlySales',
            'recentTransactions',
            'recentMaintenance'
        ));
    }
}
