<?php

namespace App\Http\Controllers;

use App\Models\MaintenanceRequest;
use App\Models\MaintenanceUpdate;
use Illuminate\Support\Facades\Auth;

class BranchManagerDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Assigned outlet
        $outlet = $user->outlet;

        // Restrict records to the manager's assigned outlet
        // and their own submitted requests
        $maintenanceQuery = MaintenanceRequest::query()
            ->where('user_id', $user->id)
            ->where('outlet_id', $user->outlet_id)
            ->whereNotNull('outlet_id');

        // Maintenance statistics
        $totalMaintenance = (clone $maintenanceQuery)->count();

        $pendingMaintenance = (clone $maintenanceQuery)
            ->where('status', 'pending')
            ->count();

        $approvedMaintenance = (clone $maintenanceQuery)
            ->where('status', 'approved')
            ->count();

        $inProgressMaintenance = (clone $maintenanceQuery)
            ->where('status', 'in_progress')
            ->count();

        $resolvedMaintenance = (clone $maintenanceQuery)
            ->where('status', 'resolved')
            ->count();

        // High priority unresolved requests
        $highPriorityMaintenance = (clone $maintenanceQuery)
            ->where('priority', 'high')
            ->where('status', '!=', 'resolved')
            ->count();

        // Maintenance completion rate
        $resolutionRate = $totalMaintenance > 0
            ? round(($resolvedMaintenance / $totalMaintenance) * 100)
            : 0;

        // Recent maintenance requests
        $recentMaintenance = (clone $maintenanceQuery)
            ->with(['category', 'outlet'])
            ->orderByDesc('submitted_at')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        // Latest administrator updates
        $recentUpdates = MaintenanceUpdate::with([
            'maintenanceRequest',
            'updatedBy'
        ])
            ->whereHas('maintenanceRequest', function ($query) use ($user) {
                $query->where('user_id', $user->id)
                    ->where('outlet_id', $user->outlet_id)
                    ->whereNotNull('outlet_id');
            })
            ->latest()
            ->limit(5)
            ->get();

        return view('branch_manager.dashboard', compact(
            'outlet',
            'totalMaintenance',
            'pendingMaintenance',
            'approvedMaintenance',
            'inProgressMaintenance',
            'resolvedMaintenance',
            'highPriorityMaintenance',
            'resolutionRate',
            'recentMaintenance',
            'recentUpdates'
        ));
    }
}