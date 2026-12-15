<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;

class CustomerTransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::where('user_id', Auth::id())
            ->with(['outlet', 'details.product'])
            ->latest('transaction_date')
            ->paginate(10);

        return view('customer.transactions.index', compact('transactions'));
    }
}
