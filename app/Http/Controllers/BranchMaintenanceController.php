<?php

namespace App\Http\Controllers;

use App\Models\MaintenanceCategory;
use App\Models\MaintenanceRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BranchMaintenanceController extends Controller
{
    public function index()
    {
        $maintenanceRequests = MaintenanceRequest::with('category')
            ->where('user_id', Auth::id())
            ->where('outlet_id', Auth::user()->outlet_id)
            ->latest()
            ->paginate(10);

        return view(
            'branch_manager.maintenance.index',
            compact('maintenanceRequests')
        );
    }

    public function create()
    {
        $categories = MaintenanceCategory::where('is_active', true)
            ->orderBy('category_name')
            ->get();

        return view(
            'branch_manager.maintenance.create',
            compact('categories')
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:maintenance_categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'priority' => ['required', 'in:low,medium,high,urgent'],
            'image' => ['nullable', 'image', 'max:5120'],
        ]);

        $category = MaintenanceCategory::where('is_active', true)
            ->findOrFail($validated['category_id']);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')
                ->store('maintenance-reports', 'public');
        }

        MaintenanceRequest::create([
            'user_id' => Auth::id(),
            'outlet_id' => Auth::user()->outlet_id,
            'category_id' => $category->id,
            'title' => $validated['title'],
            'description' => $validated['description'],
            'priority' => $validated['priority'],
            'status' => 'pending',
            'image' => $imagePath,
            'submitted_at' => now(),
        ]);

        return redirect()
            ->route('branch-manager.maintenance.index')
            ->with('success', 'Maintenance report submitted successfully.');
    }

    public function show(MaintenanceRequest $maintenanceRequest)
    {
        abort_unless(
            $maintenanceRequest->user_id === Auth::id()
            && $maintenanceRequest->outlet_id === Auth::user()->outlet_id,
            403
        );

        $maintenanceRequest->load('category', 'updates.updatedBy');

        return view(
            'branch_manager.maintenance.show',
            compact('maintenanceRequest')
        );
    }
}
