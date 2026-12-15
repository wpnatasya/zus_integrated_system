<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction History | ZUS Coffee</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #F5F4FA;
            font-family: Arial, sans-serif;
            color: #25215B;
        }

        .sidebar {
            background: #17145B;
            min-height: 100vh;
            padding: 28px 18px;
            color: white;
        }

        .brand {
            font-size: 22px;
            font-weight: 800;
            margin-bottom: 35px;
        }

        .brand span {
            color: #A9A2FF;
        }

        .sidebar a {
            display: block;
            color: #D8D6F0;
            text-decoration: none;
            padding: 13px 15px;
            border-radius: 9px;
            margin-bottom: 8px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #30258A;
            color: white;
        }

        .main-content {
            padding: 35px;
        }

        .content-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(23,20,91,0.05);
        }

        .table thead th {
            background: #F0EEFA;
            color: #25215B;
            border: none;
            white-space: nowrap;
        }

        .table td {
            vertical-align: middle;
        }

        .transaction-number {
            font-weight: bold;
            color: #30258A;
        }

        .points {
            color: #198754;
            font-weight: bold;
        }

        .logout-btn {
            width: 100%;
            color: white;
            border: 1px solid rgba(255,255,255,0.5);
            background: transparent;
            padding: 10px;
            border-radius: 9px;
        }

        .logout-btn:hover {
            background: #30258A;
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/zus-theme.css') }}">
</head>

<body>

<div class="container-fluid">
    <div class="row">

        <aside class="col-md-3 col-lg-2 sidebar">

            <div class="brand">ZUS <span>COFFEE</span></div>

            <a href="{{ url('/customer/dashboard') }}">
                <i class="bi bi-grid me-2"></i> Dashboard
            </a>

            <a href="{{ route('customer.challenges.index') }}">
                <i class="bi bi-trophy me-2"></i> Challenges
            </a>

            <a href="{{ route('customer.rewards.index') }}">
                <i class="bi bi-gift me-2"></i> Rewards
            </a>

            <a href="{{ route('customer.rewards.history') }}">
                <i class="bi bi-clock-history me-2"></i> Redemption History
            </a>

            <a href="{{ route('customer.transactions.index') }}" class="active">
                <i class="bi bi-receipt me-2"></i> Transaction History
            </a>

            <form method="POST" action="{{ route('logout') }}" class="mt-5">
                @csrf
                <button type="submit" class="logout-btn">
                    <i class="bi bi-box-arrow-left me-2"></i> Logout
                </button>
            </form>

        </aside>

        <main class="col-md-9 col-lg-10 main-content">

            <div class="mb-4">
                <h2 class="fw-bold">Transaction History</h2>
                <p class="text-muted mb-0">
                    View your previous ZUS Coffee purchases and points earned.
                </p>
            </div>

            <div class="content-card">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold mb-0">My Purchases</h5>
                    <span class="text-muted small">
                        {{ $transactions->total() }} transactions
                    </span>
                </div>

                <div class="table-responsive">

                    <table class="table table-hover align-middle">

                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Transaction Number</th>
                                <th>Outlet</th>
                                <th>Purchase Date</th>
                                <th>Total Amount</th>
                                <th>Points Earned</th>
                                <th>Items</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($transactions as $transaction)

                                <tr>
                                    <td>
                                        {{ $loop->iteration + ($transactions->currentPage() - 1) * $transactions->perPage() }}
                                    </td>

                                    <td class="transaction-number">
                                        {{ $transaction->transaction_number }}
                                    </td>

                                    <td>
                                        {{ $transaction->outlet->outlet_name ?? 'N/A' }}
                                    </td>

                                    <td>
                                        {{ $transaction->transaction_date
                                            ? $transaction->transaction_date->format('d M Y, h:i A')
                                            : '-' }}
                                    </td>

                                    <td class="fw-semibold">
                                        RM {{ number_format($transaction->total_amount, 2) }}
                                    </td>

                                    <td class="points">
                                        +{{ number_format($transaction->points_earned) }}
                                    </td>

                                    <td>
                                        @forelse($transaction->details as $detail)
                                            <div class="small">
                                                {{ $detail->product->product_name ?? 'Product unavailable' }}
                                                × {{ $detail->quantity }}
                                            </div>
                                        @empty
                                            <span class="text-muted">No items</span>
                                        @endforelse
                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <i class="bi bi-receipt fs-1 text-secondary"></i>
                                        <h6 class="fw-bold mt-3">
                                            No Transactions Found
                                        </h6>
                                        <p class="text-muted mb-0">
                                            Your purchase history will appear here.
                                        </p>
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                <div class="mt-3">
                    {{ $transactions->links('pagination::bootstrap-5') }}
                </div>

            </div>

        </main>

    </div>
</div>

</body>
</html>
