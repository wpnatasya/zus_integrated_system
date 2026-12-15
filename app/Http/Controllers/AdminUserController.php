<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Outlet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminUserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query()->with('outlet');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        $users = $query->latest()->paginate(10)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        $outlets = Outlet::where('status', 'active')
            ->orderBy('outlet_name')
            ->get();

        return view('admin.users.create', compact('outlets'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],

            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],

            'role' => [
                'required',
                Rule::in([
                    'customer',
                    'branch_manager',
                    'admin',
                ]),
            ],

            'outlet_id' => [
                'exclude_unless:role,branch_manager',
                'required_if:role,branch_manager',
                'nullable',
                'integer',
                Rule::exists('outlets', 'id')
                    ->where('status', 'active'),
            ],
        ], [
            'outlet_id.required_if' =>
                'Please assign an outlet to the branch manager.',

            'outlet_id.exists' =>
                'Please select a valid active outlet.',

            'email.unique' =>
                'This email address is already registered.',

            'password.confirmed' =>
                'The password confirmation does not match.',
        ]);

        $user = new User();

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->password = Hash::make($validated['password']);
        $user->role = $validated['role'];

        $user->outlet_id = $validated['role'] === 'branch_manager'
            ? $validated['outlet_id']
            : null;

        $user->save();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'New user account created successfully.');
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
        ]);

        $user->update($validated);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User updated successfully.');
    }

   
public function destroy(User $user)
{
    if ($user->id === auth()->id()) {
        return back()->with(
            'error',
            'You cannot delete your own administrator account.'
        );
    }

    if (
        $user->maintenanceRequests()->withTrashed()->exists() ||
        $user->transactions()->exists() ||
        $user->userChallenges()->exists() ||
        $user->redemptions()->exists()
    ) {
        return back()->with(
            'error',
            'This user cannot be deleted because they have associated system records.'
        );
    }

    $user->delete();

    return redirect()
        ->route('admin.users.index')
        ->with('success', 'User deleted successfully.');
}

}
