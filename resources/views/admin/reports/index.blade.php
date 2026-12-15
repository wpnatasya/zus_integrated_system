<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Reports | ZUS Coffee</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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

        .brand {
            font-size: 22px;
            font-weight: 800;
            margin-bottom: 35px;
        }

        .brand span {
            color: #A5B9D4;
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

        .stat-card {
            background: white;
            border-radius: 14px;
            padding: 22px;
            height: 100%;
            box-shadow: 0 4px 15px rgba(23,20,91,0.05);
        }

        .stat-icon {
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #E9EEF5;
            color: #00205B;
            border-radius: 12px;
            font-size: 21px;
            margin-bottom: 15px;
        }

        .stat-value {
            font-size: 25px;
            font-weight: 800;
            color: #00205B;
        }

        .content-card {
            background: white;
            border-radius: 14px;
            padding: 24px;
            box-shadow: 0 4px 15px rgba(23,20,91,0.05);
        }

        .form-control {
            border-radius: 8px;
            padding: 10px;
        }

        .btn-purple {
            background: #00205B;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 10px 20px;
        }

        .btn-purple:hover {
            background: #00205B;
            color: white;
        }

        .table th {
            color: #00205B;
            font-size: 13px;
            white-space: nowrap;
        }

        .table td {
            vertical-align: middle;
            font-size: 14px;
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
            background: #00205B;
        }

        @media print {
            .sidebar, .filter-section, .no-print {
                display: none !important;
            }

            .main-content {
                padding: 10px;
            }

            body {
                background: white;
            }

            .stat-card, .content-card {
                box-shadow: none;
                border: 1px solid #ddd;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/zus-theme.css') }}">
</head>

<body>

<div class="container-fluid">
    <div class="row">

        <aside class="col-md-3 col-lg-2 sidebar no-print">

            <div class="brand">ZUS <span>COFFEE</span></div>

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

            <a href="{{ route('admin.products.index') }}">
                <i class="bi bi-cup-hot me-2"></i> Product Management
            </a>

            <a href="{{ route('admin.transactions.index') }}">
                <i class="bi bi-receipt me-2"></i> Transaction Management
            </a>

            <a href="{{ route('admin.reports.index') }}" class="active">
                <i class="bi bi-bar-chart me-2"></i> Reports
            </a>

            <form method="POST" action="{{ route('logout') }}" class="mt-5">
                @csrf
                <button type="submit" class="logout-btn">
                    <i class="bi bi-box-arrow-left me-2"></i> Logout
                </button>
            </form>

        </aside>

        <main class="col-md-9 col-lg-10 main-content">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
                <div>
                    <h2 class="fw-bold">Reports & Analytics</h2>
                    <p class="text-muted mb-0">
                        Monitor system performance and business activities.
                    </p>
                </div>

                <a href="{{ route('admin.reports.download', request()->query()) }}"
   class="btn btn-danger">
    <i class="bi bi-file-earmark-pdf"></i>
    Download PDF
</a>
            </div>

            <!-- Date Filter -->

            <div class="content-card filter-section mb-4">

                <h5 class="fw-bold mb-3">
                    <i class="bi bi-calendar-range me-2"></i>
                    Filter Report Period
                </h5>

                <form method="GET" action="{{ route('admin.reports.index') }}">
                    <div class="row g-3 align-items-end">

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Start Date</label>
                            <input type="date"
                                   name="start_date"
                                   class="form-control"
                                   value="{{ $startDate }}">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">End Date</label>
                            <input type="date"
                                   name="end_date"
                                   class="form-control"
                                   value="{{ $endDate }}">
                        </div>

                        <div class="col-md-4 d-flex gap-2">
                            <button type="submit" class="btn-purple">
                                <i class="bi bi-filter me-1"></i> Apply Filter
                            </button>

                            <a href="{{ route('admin.reports.index') }}"
                               class="btn btn-outline-secondary">
                                Reset
                            </a>
                        </div>

                    </div>
                </form>

            </div>

            <!-- Sales Statistics -->

            <h5 class="fw-bold mb-3">Sales Overview</h5>

            <div class="row g-3 mb-4">

                <div class="col-md-6 col-xl-3">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="bi bi-cash-stack"></i>
                        </div>
                        <p class="text-muted mb-1">Total Sales</p>
                        <div class="stat-value">
                            RM {{ number_format($totalSales, 2) }}
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-xl-3">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="bi bi-receipt"></i>
                        </div>
                        <p class="text-muted mb-1">Total Transactions</p>
                        <div class="stat-value">
                            {{ number_format($totalTransactions) }}
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-xl-3">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="bi bi-star"></i>
                        </div>
                        <p class="text-muted mb-1">Points Awarded</p>
                        <div class="stat-value">
                            {{ number_format($totalPointsAwarded) }}
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-xl-3">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="bi bi-people"></i>
                        </div>
                        <p class="text-muted mb-1">Total Customers</p>
                        <div class="stat-value">
                            {{ number_format($totalCustomers) }}
                        </div>
                    </div>
                </div>

            </div>

            <!-- Gamification Statistics -->

            <h5 class="fw-bold mb-3">Gamification Overview</h5>

            <div class="row g-3 mb-4">

                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="bi bi-trophy"></i>
                        </div>
                        <p class="text-muted mb-1">Available Challenges</p>
                        <div class="stat-value">
                            {{ number_format($totalChallenges) }}
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="bi bi-check-circle"></i>
                        </div>
                        <p class="text-muted mb-1">Completed Challenges</p>
                        <div class="stat-value">
                            {{ number_format($completedChallenges) }}
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="bi bi-gift"></i>
                        </div>
                        <p class="text-muted mb-1">Total Reward Redemptions</p>
                        <div class="stat-value">
                            {{ number_format($totalRedemptions) }}
                        </div>
                    </div>
                </div>

            </div>

            <!-- Maintenance Statistics -->

            <h5 class="fw-bold mb-3">Maintenance Overview</h5>

            <div class="row g-3 mb-4">

                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="bi bi-tools"></i>
                        </div>
                        <p class="text-muted mb-1">Total Requests</p>
                        <div class="stat-value">
                            {{ number_format($totalMaintenance) }}
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="bi bi-hourglass-split"></i>
                        </div>
                        <p class="text-muted mb-1">Pending Requests</p>
                        <div class="stat-value">
                            {{ number_format($pendingMaintenance) }}
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="bi bi-check2-circle"></i>
                        </div>
                        <p class="text-muted mb-1">Resolved Requests</p>
                        <div class="stat-value">
                            {{ number_format($resolvedMaintenance) }}
                        </div>
                    </div>
                </div>

            </div>

            <!-- Monthly Sales -->

            <div class="content-card mb-4">

    <h5 class="fw-bold mb-3">Monthly Sales Performance</h5>

    <div style="position: relative; height: 320px;" class="mb-4">
        <canvas id="monthlySalesChart"></canvas>
    </div>

    <hr>

    <h5 class="fw-bold mb-3">Monthly Sales Summary</h5>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">

                        <thead>
                            <tr>
                                <th>Year</th>
                                <th>Month</th>
                                <th class="text-end">Sales Amount</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($monthlySales as $sale)
                                <tr>
                                    <td>{{ $sale->year }}</td>
                                    <td>
                                        {{ \Carbon\Carbon::createFromDate($sale->year, $sale->month, 1)->format('F') }}
                                    </td>
                                    <td class="text-end fw-semibold">
                                        RM {{ number_format($sale->total, 2) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-4">
                                        No sales records found for this period.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

            </div>

            <!-- Recent Transactions -->

            <div class="content-card">

                <h5 class="fw-bold mb-3">Recent Transactions</h5>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">

                        <thead>
                            <tr>
                                <th>Transaction Number</th>
                                <th>Customer</th>
                                <th>Outlet</th>
                                <th>Date</th>
                                <th>Amount</th>
                                <th>Points</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($recentTransactions as $transaction)
                                <tr>
                                    <td class="fw-semibold">
                                        {{ $transaction->transaction_number }}
                                    </td>

                                    <td>
                                        {{ $transaction->user->name ?? 'N/A' }}
                                    </td>

                                    <td>
                                        {{ $transaction->outlet->outlet_name ?? 'N/A' }}
                                    </td>

                                    <td>
                                        {{ $transaction->transaction_date
                                            ? $transaction->transaction_date->format('d M Y')
                                            : 'N/A' }}
                                    </td>

                                    <td>
                                        RM {{ number_format($transaction->total_amount, 2) }}
                                    </td>

                                    <td>
                                        {{ number_format($transaction->points_earned) }}
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        No transactions found for this period.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

            </div>

            <p class="text-muted text-center small mt-4">
                ZUS Coffee Integrated Management System
            </p>

        </main>

    </div>
</div>

<script>
  const monthlySalesData = @json($monthlySales);

    const chartLabels = monthlySalesData.map(item => {
    const month = String(item.month).padStart(2, '0');
    return month + '/' + item.year;
});

const chartValues = monthlySalesData.map(item => Number(item.total));

    const ctx = document.getElementById('monthlySalesChart');

    new Chart(ctx, {
        type: 'bar',

        data: {
            labels: chartLabels,

            datasets: [{
                label: 'Monthly Sales (RM)',
                data: chartValues,
                backgroundColor: '#00205B',
                borderColor: '#00205B',
                borderWidth: 1,
                borderRadius: 8,
                barThickness: 45
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                legend: {
                    display: true,
                    position: 'top'
                }
            },

            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Sales Amount (RM)'
                    }
                },

                x: {
                    title: {
                        display: true,
                        text: 'Month'
                    }
                }
            }
        }
    });
</script>

</body>
</html>