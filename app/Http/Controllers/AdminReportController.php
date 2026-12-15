<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Transaction;
use App\Models\Challenge;
use App\Models\UserChallenge;
use App\Models\Redemption;
use App\Models\MaintenanceRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminReportController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $transactions = Transaction::query();

        if ($startDate) {
            $transactions->whereDate('transaction_date', '>=', $startDate);
        }

        if ($endDate) {
            $transactions->whereDate('transaction_date', '<=', $endDate);
        }

        $totalSales = (clone $transactions)->sum('total_amount');

        $totalTransactions = (clone $transactions)->count();

        $totalPointsAwarded = (clone $transactions)->sum('points_earned');

        $totalCustomers = User::where('role', 'customer')->count();

        $totalChallenges = Challenge::count();

        $completedChallenges = UserChallenge::where('status', 'completed')
            ->count();

        $totalRedemptions = Redemption::count();

        $maintenanceRequests = MaintenanceRequest::query();

        if ($startDate) {
            $maintenanceRequests->whereDate('submitted_at', '>=', $startDate);
        }

        if ($endDate) {
            $maintenanceRequests->whereDate('submitted_at', '<=', $endDate);
        }

        $totalMaintenance = (clone $maintenanceRequests)->count();

        $pendingMaintenance = (clone $maintenanceRequests)
            ->where('status', 'pending')
            ->count();

        $resolvedMaintenance = (clone $maintenanceRequests)
            ->where('status', 'resolved')
            ->count();

        $monthlySales = (clone $transactions)
            ->select(
                DB::raw('YEAR(transaction_date) as year'),
                DB::raw('MONTH(transaction_date) as month'),
                DB::raw('SUM(total_amount) as total')
            )
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        $recentTransactions = (clone $transactions)
            ->with(['user', 'outlet'])
            ->latest('transaction_date')
            ->take(10)
            ->get();

        return view('admin.reports.index', compact(
            'startDate',
            'endDate',
            'totalSales',
            'totalTransactions',
            'totalPointsAwarded',
            'totalCustomers',
            'totalChallenges',
            'completedChallenges',
            'totalRedemptions',
            'totalMaintenance',
            'pendingMaintenance',
            'resolvedMaintenance',
            'monthlySales',
            'recentTransactions'
        ));
    }

    // Download Reports as PDF
    public function download(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $transactions = Transaction::query();

        if ($startDate) {
            $transactions->whereDate('transaction_date', '>=', $startDate);
        }

        if ($endDate) {
            $transactions->whereDate('transaction_date', '<=', $endDate);
        }

        $totalSales = (clone $transactions)->sum('total_amount');

        $totalTransactions = (clone $transactions)->count();

        $totalPointsAwarded = (clone $transactions)->sum('points_earned');

        $totalCustomers = User::where('role', 'customer')->count();

        $totalChallenges = Challenge::count();

        $completedChallenges = UserChallenge::where('status', 'completed')
            ->count();

        $totalRedemptions = Redemption::count();

        $maintenanceRequests = MaintenanceRequest::query();

        if ($startDate) {
            $maintenanceRequests->whereDate('submitted_at', '>=', $startDate);
        }

        if ($endDate) {
            $maintenanceRequests->whereDate('submitted_at', '<=', $endDate);
        }

        $totalMaintenance = (clone $maintenanceRequests)->count();

        $pendingMaintenance = (clone $maintenanceRequests)
            ->where('status', 'pending')
            ->count();

        $resolvedMaintenance = (clone $maintenanceRequests)
            ->where('status', 'resolved')
            ->count();

        $monthlySales = (clone $transactions)
            ->select(
                DB::raw('YEAR(transaction_date) as year'),
                DB::raw('MONTH(transaction_date) as month'),
                DB::raw('SUM(total_amount) as total')
            )
            ->groupBy('year')
            ->groupBy('month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        $recentTransactions = (clone $transactions)
            ->with(['user', 'outlet'])
            ->latest('transaction_date')
            ->take(10)
            ->get();

        $pdf = Pdf::loadView('admin.reports.pdf', compact(
            'startDate',
            'endDate',
            'totalSales',
            'totalTransactions',
            'totalPointsAwarded',
            'totalCustomers',
            'totalChallenges',
            'completedChallenges',
            'totalRedemptions',
            'totalMaintenance',
            'pendingMaintenance',
            'resolvedMaintenance',
            'monthlySales',
            'recentTransactions'
        ));

        return $pdf->download('ZUS-Coffee-Report.pdf');
    }
}
