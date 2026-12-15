<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction Details | ZUS Coffee</title>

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

        .sidebar a:hover,
        .sidebar a.active {
            background: #00205B;
            color: white;
        }

        .main-content {
            padding: 35px;
        }

        .content-card {
            background: white;
            border-radius: 15px;
            padding: 28px;
            box-shadow: 0 4px 15px rgba(23,20,91,0.05);
            margin-bottom: 22px;
        }

        .info-label {
            color: #68717C;
            font-size: 13px;
            margin-bottom: 5px;
        }

        .info-value {
            font-weight: 600;
            font-size: 15px;
        }

        .points-box {
            background: #E9EEF5;
            border-radius: 12px;
            padding: 20px;
            color: #00205B;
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

            <div class="mb-4">
                <a href="{{ route('admin.transactions.index') }}"
                   class="text-decoration-none">
                    <i class="bi bi-arrow-left"></i> Back to Transactions
                </a>

                <h2 class="fw-bold mt-3">Transaction Details</h2>

                <p class="text-muted">
                    View the complete customer purchase record.
                </p>
            </div>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="content-card">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <div class="info-label">Transaction Number</div>
                        <h5 class="fw-bold">
                            {{ $transaction->transaction_number }}
                        </h5>
                    </div>

                    <span class="badge bg-success px-3 py-2">
                        Recorded
                    </span>
                </div>

                <hr>

                <div class="row g-4">

                    <div class="col-md-4">
                        <div class="info-label">Customer Name</div>
                        <div class="info-value">
                            {{ $transaction->user->name ?? 'Unknown' }}
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="info-label">Customer Email</div>
                        <div class="info-value">
                            {{ $transaction->user->email ?? 'Unknown' }}
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="info-label">Outlet</div>
                        <div class="info-value">
                            {{ $transaction->outlet->outlet_name ?? 'Unknown' }}
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="info-label">Transaction Date</div>
                        <div class="info-value">
                            {{ $transaction->transaction_date->format('d M Y, h:i A') }}
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="info-label">Transaction ID</div>
                        <div class="info-value">
                            #{{ $transaction->id }}
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="info-label">Points Earned</div>
                        <div class="info-value">
                            {{ $transaction->points_earned }} points
                        </div>
                    </div>

                </div>

            </div>

            <div class="content-card">

                <h5 class="fw-bold mb-4">Purchased Products</h5>

                <div class="table-responsive">
                    <table class="table table-hover">

                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Unit Price</th>
                                <th>Quantity</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($transaction->details as $detail)

                                <tr>
                                    <td class="fw-semibold">
                                        {{ $detail->product->product_name ?? 'Unknown Product' }}
                                    </td>

                                    <td>
                                        RM {{ number_format($detail->unit_price, 2) }}
                                    </td>

                                    <td>
                                        {{ $detail->quantity }}
                                    </td>

                                    <td>
                                        RM {{ number_format($detail->subtotal, 2) }}
                                    </td>
                                </tr>

                            @endforeach

                        </tbody>

                        <tfoot>
                            <tr>
                                <th colspan="3" class="text-end">Total Amount</th>
                                <th>
                                    RM {{ number_format($transaction->total_amount, 2) }}
                                </th>
                            </tr>
                        </tfoot>

                    </table>
                </div>

            </div>

            <div class="points-box">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="fw-bold mb-1">Customer Points Earned</h6>
                        <small>Points credited from this purchase</small>
                    </div>

                    <h3 class="fw-bold mb-0">
                        +{{ $transaction->points_earned }}
                    </h3>
                </div>
            </div>

        </main>
    </div>
</div>

</body>
</html>
