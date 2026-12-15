<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Product;
use App\Models\Outlet;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\UserChallenge;
use App\Models\PointsHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with(['user', 'outlet'])
            ->latest('transaction_date')
            ->paginate(10);

        return view('admin.transactions.index', compact('transactions'));
    }

    public function create()
    {
        $customers = User::where('role', 'customer')
            ->orderBy('name')
            ->get();

        $products = Product::where('is_available', true)
            ->orderBy('product_name')
            ->get();

        $outlets = Outlet::where('status', 'active')
            ->orderBy('outlet_name')
            ->get();

        return view('admin.transactions.create', compact(
            'customers',
            'products',
            'outlets'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'outlet_id' => ['required', 'exists:outlets,id'],
            'products' => ['required', 'array', 'min:1'],
            'products.*.product_id' => ['required', 'distinct', 'exists:products,id'],
            'products.*.quantity' => ['required', 'integer', 'min:1'],
        ]);

        $transaction = DB::transaction(function () use ($validated) {

            $customer = User::where('role', 'customer')
                ->findOrFail($validated['user_id']);

            $outlet = Outlet::where('status', 'active')
                ->findOrFail($validated['outlet_id']);

            $totalAmount = 0;
            $details = [];

            foreach ($validated['products'] as $item) {
                $product = Product::where('is_available', true)
                    ->findOrFail($item['product_id']);

                $quantity = (int) $item['quantity'];
                $unitPrice = (float) $product->price;
                $subtotal = $unitPrice * $quantity;

                $totalAmount += $subtotal;

                $details[] = [
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'subtotal' => $subtotal,
                ];
            }

            $pointsEarned = (int) floor($totalAmount);

            $transaction = Transaction::create([
                'user_id' => $customer->id,
                'outlet_id' => $outlet->id,
                'transaction_number' => 'ZUS-' . strtoupper(Str::random(10)),
                'total_amount' => $totalAmount,
                'points_earned' => $pointsEarned,
                'transaction_date' => now(),
            ]);

            foreach ($details as $detail) {
                $transaction->details()->create($detail);
            }

            if ($pointsEarned > 0) {
                PointsHistory::create([
                    'user_id' => $customer->id,
                    'points' => $pointsEarned,
                    'type' => 'earned',
                    'description' => 'Points earned from purchase ' . $transaction->transaction_number,
                    'transaction_date' => now(),
                ]);
            }

            $challenges = UserChallenge::where('user_id', $customer->id)
                ->where('status', 'in_progress')
                ->with('challenge')
                ->get();

            foreach ($challenges as $userChallenge) {
                $challenge = $userChallenge->challenge;

                if (!$challenge || $challenge->challenge_type !== 'purchase') {
                    continue;
                }

                $userChallenge->progress = min(
                    $challenge->target_value,
                    $userChallenge->progress + 1
                );

                if ($userChallenge->progress >= $challenge->target_value) {
                    $userChallenge->status = 'completed';
                    $userChallenge->completed_at = now();

                    PointsHistory::create([
                        'user_id' => $customer->id,
                        'points' => $challenge->points_reward,
                        'type' => 'challenge_reward',
                        'description' => 'Completed challenge: ' . $challenge->title,
                        'transaction_date' => now(),
                    ]);
                }

                $userChallenge->save();
            }

            return $transaction;
        });

        return redirect()
            ->route('admin.transactions.show', $transaction->id)
            ->with('success', 'Transaction recorded successfully. Customer points and challenge progress have been updated.');
    }

    public function show(Transaction $transaction)
    {
        $transaction->load([
            'user',
            'outlet',
            'details.product',
        ]);

        return view('admin.transactions.show', compact('transaction'));
    }
}
