<?php

namespace App\Http\Controllers;

use App\Models\MaintenanceRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MaintenanceRequestController extends Controller
{
    public function index(Request $request)
    {
        $query = MaintenanceRequest::with([
            'user',
            'outlet',
            'category'
        ])->latest();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        $maintenanceRequests = $query->paginate(10)->withQueryString();

        return view(
            'admin.maintenance.index',
            compact('maintenanceRequests')
        );
    }

    public function show(MaintenanceRequest $maintenanceRequest)
    {
        $maintenanceRequest->load([
            'user',
            'outlet',
            'category',
            'updates.updatedBy'
        ]);

        return view(
            'admin.maintenance.show',
            compact('maintenanceRequest')
        );
    }

    public function update(
        Request $request,
        MaintenanceRequest $maintenanceRequest
    ) {
        $validated = $request->validate([
            'status' => [
                'required',
                'in:pending,approved,in_progress,resolved'
            ],
            'remarks' => ['nullable', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use (
            $maintenanceRequest,
            $validated
        ) {
            $record = MaintenanceRequest::lockForUpdate()
                ->findOrFail($maintenanceRequest->id);

            $oldStatus = $record->status;

            $record->update([
                'status' => $validated['status'],
            ]);

            if (
                $oldStatus !== $validated['status'] ||
                !empty($validated['remarks'])
            ) {
                $record->updates()->create([
                    'updated_by' => auth()->id(),
                    'old_status' => $oldStatus,
                    'new_status' => $validated['status'],
                    'remarks' => $validated['remarks'] ?? null,
                ]);
            }
        });

        return redirect()
            ->route('admin.maintenance.show', $maintenanceRequest)
            ->with('success', 'Maintenance request updated successfully.');
    }

    public function destroy(MaintenanceRequest $maintenanceRequest)
    {
        $archived = DB::transaction(function () use ($maintenanceRequest) {
            $record = MaintenanceRequest::lockForUpdate()
                ->findOrFail($maintenanceRequest->id);

            if ($record->status !== 'resolved') {
                return false;
            }

            $record->updates()->create([
                'updated_by' => auth()->id(),
                'old_status' => $record->status,
                'new_status' => $record->status,
                'remarks' => 'Maintenance report archived by administrator.',
            ]);

            $record->delete();

            return true;
        });

        if (!$archived) {
            return back()->with(
                'error',
                'Only resolved maintenance reports can be archived.'
            );
        }

        return redirect()
            ->route('admin.maintenance.index')
            ->with('success', 'Maintenance report archived successfully.');
    }

    public function archived(Request $request)
    {
        $query = MaintenanceRequest::onlyTrashed()
            ->with(['user', 'outlet', 'category'])
            ->orderByDesc('deleted_at');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $maintenanceRequests = $query
            ->paginate(10)
            ->withQueryString();

        return view(
            'admin.maintenance.archived',
            compact('maintenanceRequests')
        );
    }

    public function restore($id)
    {
        DB::transaction(function () use ($id) {
            $maintenanceRequest = MaintenanceRequest::onlyTrashed()
                ->lockForUpdate()
                ->findOrFail($id);

            $maintenanceRequest->restore();

            $maintenanceRequest->updates()->create([
                'updated_by' => auth()->id(),
                'old_status' => $maintenanceRequest->status,
                'new_status' => $maintenanceRequest->status,
                'remarks' => 'Maintenance report restored by administrator.',
            ]);
        });

        return redirect()
            ->route('admin.maintenance.archived')
            ->with('success', 'Maintenance report restored successfully.');
    }
}