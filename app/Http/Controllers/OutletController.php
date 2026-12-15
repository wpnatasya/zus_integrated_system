<?php

namespace App\Http\Controllers;

use App\Models\Outlet;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OutletController extends Controller
{
    // Display all outlets
    public function index()
    {
        $outlets = Outlet::latest()->paginate(10);

        return view('admin.outlets.index', compact('outlets'));
    }

    // Show the add outlet form
    public function create()
    {
        return view('admin.outlets.create');
    }

    // Save a new outlet
    public function store(Request $request)
    {
        $validated = $request->validate([
            'outlet_name' => ['required', 'string', 'max:255'],
            'outlet_code' => ['required', 'string', 'max:50', 'unique:outlets,outlet_code'],
            'address' => ['required', 'string'],
            'city' => ['required', 'string', 'max:100'],
            'state' => ['required', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:30'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);

        Outlet::create($validated);

        return redirect()
            ->route('admin.outlets.index')
            ->with('success', 'Outlet added successfully.');
    }

    // Show the edit outlet form
    public function edit(Outlet $outlet)
    {
        return view('admin.outlets.edit', compact('outlet'));
    }

    // Update outlet details
    public function update(Request $request, Outlet $outlet)
    {
        $validated = $request->validate([
            'outlet_name' => ['required', 'string', 'max:255'],
            'outlet_code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('outlets', 'outlet_code')->ignore($outlet->id),
            ],
            'address' => ['required', 'string'],
            'city' => ['required', 'string', 'max:100'],
            'state' => ['required', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:30'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);

        $outlet->update($validated);

        return redirect()
            ->route('admin.outlets.index')
            ->with('success', 'Outlet updated successfully.');
    }

    // Delete an outlet
    public function destroy(Outlet $outlet)
    {
        if ($outlet->users()->exists() || $outlet->maintenanceRequests()->withTrashed()->exists() || $outlet->transactions()->exists()) {
            return back()->with('error', 'This outlet cannot be deleted because it has associated users, maintenance requests, or transactions.');
        }

        $outlet->delete();

        return redirect()
            ->route('admin.outlets.index')
            ->with('success', 'Outlet deleted successfully.');
    }
}
