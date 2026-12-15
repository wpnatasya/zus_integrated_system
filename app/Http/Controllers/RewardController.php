<?php

namespace App\Http\Controllers;

use App\Models\Reward;
use Illuminate\Http\Request;

class RewardController extends Controller
{
    public function index()
    {
        $rewards = Reward::latest()->paginate(10);

        return view('admin.rewards.index', compact('rewards'));
    }

    public function create()
    {
        return view('admin.rewards.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'reward_name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'points_required' => ['required', 'integer', 'min:1'],
            'stock' => ['required', 'integer', 'min:0'],
            'is_active' => ['required', 'boolean'],
        ]);

        Reward::create($validated);

        return redirect()
            ->route('admin.rewards.index')
            ->with('success', 'Reward created successfully.');
    }

    public function edit(Reward $reward)
    {
        return view('admin.rewards.edit', compact('reward'));
    }

    public function update(Request $request, Reward $reward)
    {
        $validated = $request->validate([
            'reward_name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'points_required' => ['required', 'integer', 'min:1'],
            'stock' => ['required', 'integer', 'min:0'],
            'is_active' => ['required', 'boolean'],
        ]);

        $reward->update($validated);

        return redirect()
            ->route('admin.rewards.index')
            ->with('success', 'Reward updated successfully.');
    }

    public function destroy(Reward $reward)
    {
        if ($reward->redemptions()->exists()) {
            return back()->with(
                'error',
                'This reward cannot be deleted because customers have already redeemed it.'
            );
        }

        $reward->delete();

        return redirect()
            ->route('admin.rewards.index')
            ->with('success', 'Reward deleted successfully.');
    }
}
