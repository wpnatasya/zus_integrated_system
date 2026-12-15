<?php

namespace App\Http\Controllers;

use App\Models\SignatureCreation;
use App\Models\UserChallenge;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerSignatureController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $completedChallenges = UserChallenge::where('user_id', $userId)
            ->where('status', 'completed')
            ->count();

        $isUnlocked = $completedChallenges >= 3;

        $creations = SignatureCreation::where('user_id', $userId)
            ->latest()
            ->get();

        return view('customer.signature.index', compact(
            'completedChallenges',
            'isUnlocked',
            'creations'
        ));
    }

    public function store(Request $request)
    {
        $userId = Auth::id();

        $completedChallenges = UserChallenge::where('user_id', $userId)
            ->where('status', 'completed')
            ->count();

        if ($completedChallenges < 3) {
            return redirect()->back()->with(
                'error',
                'Complete 3 challenges to unlock Signature Creation.'
            );
        }

        $validated = $request->validate([
            'drink_name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'base_drink' => 'required|string|max:100',
            'syrup' => 'nullable|string|max:100',
            'milk_option' => 'nullable|string|max:100',
            'topping' => 'nullable|string|max:100',
            'image' => 'nullable|image|max:5120',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('signature-creations', 'public');
        }

        $validated['user_id'] = $userId;

        SignatureCreation::create($validated);

        return redirect()
            ->route('customer.signature.index')
            ->with('success', 'Your signature drink has been created successfully!');
    }
}
