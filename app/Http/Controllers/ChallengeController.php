<?php

namespace App\Http\Controllers;

use App\Models\Challenge;
use Illuminate\Http\Request;

class ChallengeController extends Controller
{
    public function index()
    {
        $challenges = Challenge::latest()->paginate(10);

        return view('admin.challenges.index', compact('challenges'));
    }

    public function create()
    {
        return view('admin.challenges.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'challenge_type' => ['required', 'string', 'max:100'],
            'target_value' => ['required', 'integer', 'min:1'],
            'points_reward' => ['required', 'integer', 'min:0'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'is_active' => ['required', 'boolean'],
        ]);

        Challenge::create($validated);

        return redirect()
            ->route('admin.challenges.index')
            ->with('success', 'Challenge created successfully.');
    }

    public function edit(Challenge $challenge)
    {
        return view('admin.challenges.edit', compact('challenge'));
    }

    public function update(Request $request, Challenge $challenge)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'challenge_type' => ['required', 'string', 'max:100'],
            'target_value' => ['required', 'integer', 'min:1'],
            'points_reward' => ['required', 'integer', 'min:0'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'is_active' => ['required', 'boolean'],
        ]);

        $challenge->update($validated);

        return redirect()
            ->route('admin.challenges.index')
            ->with('success', 'Challenge updated successfully.');
    }

    public function destroy(Challenge $challenge)
    {
        if ($challenge->userChallenges()->exists()) {
            return back()->with(
                'error',
                'This challenge cannot be deleted because customers are already participating in it.'
            );
        }

        $challenge->delete();

        return redirect()
            ->route('admin.challenges.index')
            ->with('success', 'Challenge deleted successfully.');
    }
}
