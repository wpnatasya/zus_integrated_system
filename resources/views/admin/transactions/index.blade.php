<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction Management | ZUS Coffee</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #F8F7F2;
            font-family: Arial, sans-serif;
            color: #00205B;
        }

        .sidebar {
            background: #00205B;
            min-height: 100vh;
            padding: 28px 18px;
            color: white;
        }

        .sidebar h4 {
            font-weight: 800;
            margin-bottom: 35px;
        }

        .sidebar a {
            display: block;
            color: #DADDDC;
            text-decoration: none;
            padding: 13px 15px;
            border-radius: 9px;
            margin-bottom: 8px;
        }

        .sidebar a.active,
        .sidebar a:hover {
            background: #00205B;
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

        .btn-purple {
            background: #00205B;
            color: white;
            border: none;
        }

        .btn-purple:hover {
            background: #00205B;
            color: white;
        }

        .table th {
            color: #68717C;
            font-size: 13px;
        }

        .table td {
            vertical-align: middle;
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/zus-theme.css') }}">
</head>

<body>

<div class="container-fluid">
    <div class="row">

        <aside class="col-md-3 col-lg-2 sidebar">
            <h4>ZUS COFFEE</h4>

            <a href="{{ url('/admin/dashboard') }}">
                <i class="bi bi-grid me-2"></i> Dashboard
            </a>

            <a href="{{ route('admin.users.index') }}">
                <i class="bi bi-people me-2"></i> User Management
            </a>

            <a href="{{ route('admin.outlets.index') }}">
                <i class="bi bi-shop me-2"></i> Outlet Management
            </a>

            <a href="{{ route('admin.challenges.index') }}">
                <i class="bi bi-trophy me-2"></i> Challenge Management
            </a>

            <a href="{{ route('admin.rewards.index') }}">
                <i class="bi bi-gift me-2"></i> Reward Management
            </a>

            <a href="{{ route('admin.maintenance.index') }}">
                <i class="bi bi-tools me-2"></i> Maintenance Reports
            </a>

            <a href="{{ route('admin.transactions.index') }}" class="active">
                <i class="bi bi-receipt me-2"></i> Transaction Management
            </a>

            <form action="{{ route('logout') }}" method="POST" class="mt-4">
                @csrf
                <button class="btn btn-outline-light w-100">
                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                </button>
            </form>
        </aside>

        <main class="col-md-9 col-lg-10 main-content">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold mb-1">Transaction Management</h2>
                    <p class="text-muted mb-0">
                        Manage and monitor customer purchases.
                    </p>
                </div>

                <a href="{{ route('admin.transactions.create') }}"
                   class="btn btn-purple">
                    <i class="bi bi-plus-lg me-1"></i> Record Transaction
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="content-card">

                <div class="table-responsive">
                    <table class="table table-hover align-middle">

                        <thead>
                            <tr>
                                <th>Transaction No.</th>
                                <th>Customer</th>
                                <th>Outlet</th>
                                <th>Total Amount</th>
                                <th>Points Earned</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($transactions as $transaction)

                                <tr>
                                    <td class="fw-semibold">
                                        {{ $transaction->transaction_number }}
                                    </td>

                                    <td>
                                        {{ $transaction->user->name ?? 'Unknown' }}
                                    </td>

                                    <td>
                                        {{ $transaction->outlet->outlet_name ?? 'Unknown' }}
                                    </td>

                                    <td>
                                        RM {{ number_format($transaction->total_amount, 2) }}
                                    </td>

                                    <td>
                                        {{ $transaction->points_earned }} points
                                    </td>

                                    <td>
                                        {{ $transaction->transaction_date->format('d M Y, h:i A') }}
                                    </td>

                                    <td>
                                        <a href="{{ route('admin.transactions.show', $transaction->id) }}"
                                           class="btn btn-sm btn-outline-primary">
                                            View
                                        </a>
                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="7" class="text-center py-5 text-muted">
                                        No transactions recorded yet.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>
                </div>

                <div class="mt-3">
                    {{ $transactions->links() }}
                </div>

            </div>

        </main>
    </div>
</div>

</body>
</html>
