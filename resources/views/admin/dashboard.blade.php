<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Administrator Dashboard | ZUS Coffee</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/zus-theme.css') }}">

    <link rel="icon" href="{{ asset('images/zus-logo.png') }}">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>

        :root {
            --navy: #00205B;
            --dark-navy: #001638;
            --cream: #F8F7F2;
            --white: #FFFFFF;
            --soft-cream: #F0EFE9;
            --muted: #68717C;
            --border: #DADDDC;
            --light-blue: #E9EEF5;
            --sidebar-width: 265px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--cream) !important;
            font-family: 'DM Sans', Arial, sans-serif !important;
            color: var(--navy) !important;
            -webkit-font-smoothing: antialiased;
        }

        /* Sidebar */

        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 100;
            background: var(--navy) !important;
            color: var(--cream);
            padding: 30px 18px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
        }

        .sidebar-brand {
            padding: 8px 15px 30px;
            border-bottom: 1px solid rgba(255,255,255,0.18);
            margin-bottom: 25px;
        }

        .sidebar-brand h2 {
            color: var(--cream);
            font-size: 27px;
            font-weight: 600;
            letter-spacing: -0.8px;
            margin-bottom: 8px;
        }

        .sidebar-brand p {
            color: #D5DDEB;
            font-size: 10px;
            letter-spacing: 1.5px;
            margin: 0;
        }

        .nav-category {
            color: #AABBD5;
            font-size: 10px;
            font-weight: 500;
            letter-spacing: 1.5px;
            padding: 12px 15px 8px;
            margin-top: 10px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 14px;
            color: #DCE4F0;
            text-decoration: none;
            font-size: 13px;
            font-weight: 400;
            border-radius: 2px;
            border-left: 3px solid transparent;
            margin-bottom: 4px;
            transition: all 0.2s ease;
        }

        .sidebar a i {
            font-size: 17px;
            width: 22px;
            flex-shrink: 0;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: rgba(255,255,255,0.12) !important;
            color: var(--cream) !important;
            border-left-color: var(--cream);
        }

        .sidebar-bottom {
            margin-top: auto;
            padding-top: 30px;
        }

        .logout-button {
            width: 100%;
            background: transparent;
            color: var(--cream);
            border: 1px solid rgba(255,255,255,0.5);
            border-radius: 2px;
            padding: 12px;
            font-size: 13px;
            transition: all 0.2s ease;
        }

        .logout-button:hover {
            background: var(--cream);
            color: var(--navy);
        }

        /* Main Layout */

        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
        }

        .dashboard-header {
            background: var(--cream);
            border-bottom: 1px solid var(--border);
            padding: 18px 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
        }

        .header-brand {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .header-logo {
            width: 85px;
            height: 85px;
            object-fit: contain;
        }

        .header-brand h4 {
            color: var(--navy);
            font-size: 22px;
            font-weight: 600;
            letter-spacing: -0.5px;
            margin-bottom: 5px;
        }

        .header-brand p {
            color: var(--muted);
            font-size: 12px;
            margin: 0;
        }

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .profile-icon {
            width: 43px;
            height: 43px;
            background: var(--light-blue);
            color: var(--navy);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            border-radius: 50%;
        }

        .profile-name {
            color: var(--navy);
            font-size: 14px;
            font-weight: 600;
        }

        .profile-role {
            color: var(--muted);
            font-size: 11px;
        }

        .dashboard-content {
            padding: 30px;
        }

        /* Welcome Section */

        .welcome-card {
            background: var(--navy);
            color: var(--cream);
            border-radius: 2px;
            padding: 35px;
            margin-bottom: 35px;
        }

        .welcome-eyebrow {
            color: #D5DDEB;
            font-size: 10px;
            font-weight: 500;
            letter-spacing: 2px;
            margin-bottom: 15px;
        }

        .welcome-card h2 {
            color: var(--cream);
            font-size: clamp(26px, 3vw, 36px);
            font-weight: 600;
            letter-spacing: -1px;
            margin-bottom: 12px;
        }

        .welcome-card p {
            color: #D5DDEB;
            font-size: 14px;
            line-height: 1.8;
            max-width: 650px;
            margin-bottom: 0;
        }

        .welcome-icon {
            color: var(--cream);
            font-size: 65px;
            opacity: 0.85;
        }

        /* Section Headings */

        .section-eyebrow {
            color: var(--muted);
            font-size: 10px;
            font-weight: 500;
            letter-spacing: 1.5px;
            margin-bottom: 8px;
        }

        .section-title {
            color: var(--navy);
            font-size: 20px;
            font-weight: 600;
            letter-spacing: -0.4px;
            margin-bottom: 20px;
        }

        .section-description {
            color: var(--muted);
            font-size: 12px;
            margin-top: -12px;
            margin-bottom: 20px;
        }

        /* Statistics */

        .stat-card {
            background: var(--white);
            border: 1px solid var(--border) !important;
            border-radius: 2px !important;
            padding: 22px;
            height: 100%;
            box-shadow: none !important;
            transition: border-color 0.2s ease;
        }

        .stat-card:hover {
            border-color: var(--navy) !important;
        }

        .stat-icon {
            width: 42px;
            height: 42px;
            background: var(--light-blue);
            color: var(--navy);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            border-radius: 2px;
            margin-bottom: 20px;
        }

        .stat-card h3 {
            color: var(--navy);
            font-size: clamp(20px, 2vw, 28px);
            font-weight: 600;
            letter-spacing: -0.6px;
            overflow-wrap: anywhere;
            margin-bottom: 7px;
        }

        .stat-card p {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.6;
            margin-bottom: 0;
        }

        .stat-pending .stat-icon {
            background: #FFF3DA;
            color: #9A6700;
        }

        .stat-approved .stat-icon {
            background: #E9EEF5;
            color: var(--navy);
        }

        .stat-progress .stat-icon {
            background: #E3F2FA;
            color: #24749C;
        }

        .stat-resolved .stat-icon {
            background: #E6F2E9;
            color: #28734A;
        }

        /* Content Panels */

        .section-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 2px;
            padding: 25px;
            height: 100%;
        }

        .chart-wrap {
            position: relative;
            height: 290px;
        }

        /* Quick Actions */

        .quick-action {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            height: 100%;
            background: var(--cream);
            border: 1px solid var(--border);
            border-radius: 2px;
            color: var(--navy);
            text-decoration: none;
            padding: 18px;
            transition: all 0.2s ease;
        }

        .quick-action:hover {
            background: var(--navy);
            color: var(--cream);
            border-color: var(--navy);
        }

        .quick-action-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .quick-action-info i {
            font-size: 20px;
            flex-shrink: 0;
        }

        .quick-action span {
            font-size: 12px;
            font-weight: 500;
        }

        .quick-action > i {
            font-size: 14px;
            flex-shrink: 0;
        }

        /* Buttons */

        .btn-custom {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: var(--navy);
            color: var(--cream);
            border: 1px solid var(--navy);
            border-radius: 2px;
            padding: 9px 15px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 500;
            white-space: nowrap;
            transition: all 0.2s ease;
        }

        .btn-custom:hover {
            background: var(--dark-navy);
            color: var(--cream);
        }

        /* Tables */

        .dashboard-table {
            margin-bottom: 0;
        }

        .dashboard-table thead th {
            background: var(--navy) !important;
            color: var(--cream) !important;
            padding: 14px !important;
            font-size: 10px;
            font-weight: 500;
            letter-spacing: 0.7px;
            text-transform: uppercase;
            white-space: nowrap;
            border: none;
        }

        .dashboard-table tbody td {
            color: #343E4D;
            padding: 16px 14px !important;
            font-size: 12px;
            vertical-align: middle;
            border-bottom: 1px solid #E7E8E5;
        }

        .dashboard-table tbody tr:hover td {
            background: var(--cream);
        }

        .transaction-number {
            color: var(--navy);
            font-weight: 600;
            white-space: nowrap;
        }

        .amount {
            color: var(--navy);
            font-weight: 600;
            white-space: nowrap;
        }

        .empty-state {
            color: var(--muted);
            text-align: center;
            padding: 30px 15px !important;
            font-size: 13px;
        }

        /* Status Indicators */

        .status-label {
            display: inline-block;
            font-size: 10px;
            font-weight: 500;
            padding: 6px 10px;
            border-radius: 2px;
            white-space: nowrap;
        }

        .status-pending {
            background: #FFF3DA;
            color: #916000;
        }

        .status-approved {
            background: #E9EEF5;
            color: var(--navy);
        }

        .status-in_progress {
            background: #E3F2FA;
            color: #24749C;
        }

        .status-resolved {
            background: #E6F2E9;
            color: #28734A;
        }

        .priority-low {
            color: #28734A;
            font-weight: 500;
        }

        .priority-medium {
            color: #916000;
            font-weight: 500;
        }

        .priority-high,
        .priority-urgent {
            color: #B42318;
            font-weight: 600;
        }

        /* Footer */

        .dashboard-footer {
            text-align: center;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.9;
            padding: 25px 15px;
            border-top: 1px solid var(--border);
            margin-top: 35px;
        }

        /* Responsive Layout */

        @media (max-width: 1199px) {

            .dashboard-content {
                padding: 25px;
            }

            .stat-card {
                padding: 18px;
            }

        }

        @media (max-width: 991px) {

            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
                min-height: auto;
                padding: 20px;
            }

            .sidebar-brand {
                margin-bottom: 10px;
                padding-bottom: 20px;
            }

            .sidebar nav {
                display: flex;
                flex-wrap: wrap;
                gap: 5px;
            }

            .nav-category {
                width: 100%;
            }

            .sidebar a {
                display: inline-flex;
                font-size: 12px;
                padding: 10px 12px;
            }

            .sidebar-bottom {
                padding-top: 20px;
            }

            .logout-button {
                max-width: 180px;
            }

            .main-content {
                margin-left: 0;
            }

        }

        @media (max-width: 576px) {

            .dashboard-header {
                padding: 15px;
            }

            .header-logo {
                width: 65px;
                height: 65px;
            }

            .header-brand h4 {
                font-size: 18px;
            }

            .header-brand p {
                font-size: 10px;
            }

            .dashboard-content {
                padding: 15px;
            }

            .welcome-card {
                padding: 25px;
            }

            .welcome-icon {
                display: none;
            }

            .stat-card {
                padding: 16px;
            }

            .stat-card h3 {
                font-size: 22px;
            }

            .section-card {
                padding: 18px;
            }

            .chart-wrap {
                height: 250px;
            }

        }

    </style>

</head>

<body>

@php

    $businessStats = [
        [
            'label' => 'Total Customers',
            'value' => $totalCustomers,
            'icon' => 'bi-people',
        ],
        [
            'label' => 'Total Outlets',
            'value' => $totalOutlets,
            'icon' => 'bi-shop',
        ],
        [
            'label' => 'Total Sales',
            'value' => 'RM ' . number_format($totalSales, 2),
            'icon' => 'bi-wallet2',
        ],
        [
            'label' => 'Total Transactions',
            'value' => $totalTransactions,
            'icon' => 'bi-receipt',
        ],
        [
            'label' => 'Total Products',
            'value' => $totalProducts,
            'icon' => 'bi-cup-straw',
        ],
    ];

    $gamificationStats = [
        [
            'label' => 'Active Challenges',
            'value' => $activeChallenges,
            'icon' => 'bi-bullseye',
        ],
        [
            'label' => 'Purchase Points Awarded',
            'value' => $totalPointsAwarded,
            'icon' => 'bi-star',
        ],
        [
            'label' => 'Reward Redemptions',
            'value' => $totalRedemptions,
            'icon' => 'bi-gift',
        ],
    ];

    $maintenanceStats = [
        [
            'label' => 'Total Maintenance',
            'value' => $totalMaintenance,
            'icon' => 'bi-tools',
            'class' => '',
        ],
        [
            'label' => 'Pending Maintenance',
            'value' => $pendingMaintenance,
            'icon' => 'bi-hourglass-split',
            'class' => 'stat-pending',
        ],
        [
            'label' => 'Approved Maintenance',
            'value' => $approvedMaintenance,
            'icon' => 'bi-check-circle',
            'class' => 'stat-approved',
        ],
        [
            'label' => 'In Progress',
            'value' => $inProgressMaintenance,
            'icon' => 'bi-arrow-repeat',
            'class' => 'stat-progress',
        ],
        [
            'label' => 'Resolved Maintenance',
            'value' => $resolvedMaintenance,
            'icon' => 'bi-check2-all',
            'class' => 'stat-resolved',
        ],
    ];

    $quickActions = [
        [
            'label' => 'User Management',
            'icon' => 'bi-people',
            'route' => 'admin.users.index',
        ],
        [
            'label' => 'Outlet Management',
            'icon' => 'bi-shop',
            'route' => 'admin.outlets.index',
        ],
        [
            'label' => 'Product Management',
            'icon' => 'bi-cup-straw',
            'route' => 'admin.products.index',
        ],
        [
            'label' => 'Transaction Management',
            'icon' => 'bi-receipt',
            'route' => 'admin.transactions.index',
        ],
        [
            'label' => 'Challenge Management',
            'icon' => 'bi-bullseye',
            'route' => 'admin.challenges.index',
        ],
        [
            'label' => 'Reward Management',
            'icon' => 'bi-gift',
            'route' => 'admin.rewards.index',
        ],
        [
            'label' => 'Maintenance Reports',
            'icon' => 'bi-tools',
            'route' => 'admin.maintenance.index',
        ],
        [
            'label' => 'Reports & Analytics',
            'icon' => 'bi-file-earmark-bar-graph',
            'route' => 'admin.reports.index',
        ],
    ];

@endphp

<!-- SIDEBAR -->

<aside class="sidebar">

    <div class="sidebar-brand">

        <h2>ZUS COFFEE</h2>

        <p>ADMINISTRATOR PORTAL</p>

    </div>

    <nav aria-label="Administrator navigation">

        <div class="nav-category">
            OVERVIEW
        </div>

        <a href="{{ route('admin.dashboard') }}"
           class="active"
           aria-current="page">

            <i class="bi bi-grid"></i>
            Dashboard

        </a>

        <div class="nav-category">
            BUSINESS MANAGEMENT
        </div>

        <a href="{{ route('admin.users.index') }}">

            <i class="bi bi-people"></i>
            User Management

        </a>

        <a href="{{ route('admin.outlets.index') }}">

            <i class="bi bi-shop"></i>
            Outlet Management

        </a>

        <a href="{{ route('admin.products.index') }}">

            <i class="bi bi-cup-straw"></i>
            Product Management

        </a>

        <a href="{{ route('admin.transactions.index') }}">

            <i class="bi bi-receipt"></i>
            Transaction Management

        </a>

        <div class="nav-category">
            GAMIFICATION
        </div>

        <a href="{{ route('admin.challenges.index') }}">

            <i class="bi bi-bullseye"></i>
            Challenge Management

        </a>

        <a href="{{ route('admin.rewards.index') }}">

            <i class="bi bi-gift"></i>
            Reward Management

        </a>

        <div class="nav-category">
            OUTLET OPERATIONS
        </div>

        <a href="{{ route('admin.maintenance.index') }}">

            <i class="bi bi-tools"></i>
            Maintenance Reports

        </a>

        <div class="nav-category">
            ANALYTICS
        </div>

        <a href="{{ route('admin.reports.index') }}">

            <i class="bi bi-file-earmark-bar-graph"></i>
            Reports & Analytics

        </a>

        <div class="nav-category">
            ACCOUNT
        </div>

        <a href="{{ url('/') }}">

            <i class="bi bi-house"></i>
            Back to Homepage

        </a>

    </nav>

    <div class="sidebar-bottom">

        <form action="{{ url('/logout') }}" method="POST">

            @csrf

            <button type="submit" class="logout-button">

                <i class="bi bi-box-arrow-right me-2"></i>
                Sign Out

            </button>

        </form>

    </div>

</aside>

<!-- MAIN CONTENT -->

<main class="main-content">

    <!-- HEADER -->

    <header class="dashboard-header">

        <div class="header-brand">

            <img src="{{ asset('images/zus-logo.png') }}"
                 alt="ZUS Coffee Logo"
                 class="header-logo">

            <div>

                <h4>Administrator Dashboard</h4>

                <p>ZUS Coffee Integrated Management System</p>

            </div>

        </div>

        <div class="admin-profile">

            <div class="profile-icon">

                <i class="bi bi-person"></i>

            </div>

            <div>

                <div class="profile-name">
                    {{ Auth::user()->name }}
                </div>

                <div class="profile-role">
                    Administrator
                </div>

            </div>

        </div>

    </header>

    <div class="dashboard-content">

        <!-- WELCOME SECTION -->

        <section class="welcome-card">

            <div class="row align-items-center">

                <div class="col-md-9">

                    <div class="welcome-eyebrow">
                        ZUS COFFEE / MANAGEMENT PORTAL
                    </div>

                    <h2>
                        Welcome, {{ Auth::user()->name }}.
                    </h2>

                    <p>
                        Manage customers, outlets, gamification
                        activities and maintenance operations
                        from one central platform.
                    </p>

                </div>

                <div class="col-md-3 text-center">

                    <i class="bi bi-grid-1x2 welcome-icon"></i>

                </div>

            </div>

        </section>

        <!-- BUSINESS STATISTICS -->

        <section class="mb-5">

            <div class="section-eyebrow">
                BUSINESS PERFORMANCE
            </div>

            <h5 class="section-title">
                Business overview
            </h5>

            <div class="row g-3">

                @foreach($businessStats as $stat)

                    <div class="col-6 col-lg-4 col-xxl">

                        <div class="stat-card">

                            <div class="stat-icon">

                                <i class="bi {{ $stat['icon'] }}"></i>

                            </div>

                            <h3>{{ $stat['value'] }}</h3>

                            <p>{{ $stat['label'] }}</p>

                        </div>

                    </div>

                @endforeach

            </div>

        </section>

        <!-- GAMIFICATION STATISTICS -->

        <section class="mb-5">

            <div class="section-eyebrow">
                CUSTOMER ENGAGEMENT
            </div>

            <h5 class="section-title">
                Gamification overview
            </h5>

            <div class="row g-3">

                @foreach($gamificationStats as $stat)

                    <div class="col-12 col-sm-4">

                        <div class="stat-card">

                            <div class="stat-icon">

                                <i class="bi {{ $stat['icon'] }}"></i>

                            </div>

                            <h3>{{ $stat['value'] }}</h3>

                            <p>{{ $stat['label'] }}</p>

                        </div>

                    </div>

                @endforeach

            </div>

        </section>

        <!-- MAINTENANCE STATISTICS -->

        <section class="mb-5">

            <div class="section-eyebrow">
                OUTLET OPERATIONS
            </div>

            <h5 class="section-title">
                Maintenance overview
            </h5>

            <div class="row g-3">

                @foreach($maintenanceStats as $stat)

                    <div class="col-6 col-lg-4 col-xxl">

                        <div class="stat-card {{ $stat['class'] }}">

                            <div class="stat-icon">

                                <i class="bi {{ $stat['icon'] }}"></i>

                            </div>

                            <h3>{{ $stat['value'] }}</h3>

                            <p>{{ $stat['label'] }}</p>

                        </div>

                    </div>

                @endforeach

            </div>

        </section>

        <!-- ANALYTICS -->

        <div class="section-eyebrow">
            PERFORMANCE ANALYTICS
        </div>

        <h5 class="section-title">
            Business insights
        </h5>

        <div class="row g-4 mb-5">

            <div class="col-xl-7">

                <section class="section-card">

                    <h5 class="section-title">
                        Monthly Sales Performance
                    </h5>

                    <p class="section-description">
                        Recorded sales revenue by month.
                    </p>

                    @if($monthlySales->isEmpty())

                        <p class="empty-state">
                            No sales recorded yet.
                        </p>

                    @else

                        <div class="chart-wrap">

                            <canvas id="salesChart"
                                    aria-label="Monthly sales chart"
                                    role="img">
                            </canvas>

                        </div>

                    @endif

                </section>

            </div>

            <div class="col-xl-5">

                <section class="section-card">

                    <h5 class="section-title">
                        Maintenance Status Overview
                    </h5>

                    <p class="section-description">
                        Distribution of maintenance requests.
                    </p>

                    @if($totalMaintenance > 0)

                        <div class="chart-wrap">

                            <canvas id="maintenanceChart"
                                    aria-label="Maintenance status chart"
                                    role="img">
                            </canvas>

                        </div>

                    @else

                        <p class="empty-state">
                            No maintenance requests recorded yet.
                        </p>

                    @endif

                </section>

            </div>

        </div>

        <!-- QUICK ACTIONS -->

        <section class="section-card mb-4">

            <div class="section-eyebrow">
                MANAGEMENT TOOLS
            </div>

            <h5 class="section-title">
                Quick actions
            </h5>

            <div class="row g-3">

                @foreach($quickActions as $action)

                    <div class="col-md-6 col-xl-3">

                        <a href="{{ route($action['route']) }}"
                           class="quick-action">

                            <div class="quick-action-info">

                                <i class="bi {{ $action['icon'] }}"></i>

                                <span>
                                    {{ $action['label'] }}
                                </span>

                            </div>

                            <i class="bi bi-arrow-up-right"></i>

                        </a>

                    </div>

                @endforeach

            </div>

        </section>

        <!-- RECENT TRANSACTIONS -->

        <section class="section-card mb-4">

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

                <div>

                    <div class="section-eyebrow">
                        SALES ACTIVITY
                    </div>

                    <h5 class="section-title mb-0">
                        Recent transactions
                    </h5>

                </div>

                <a href="{{ route('admin.transactions.index') }}"
                   class="btn-custom">

                    View All
                    <i class="bi bi-arrow-right"></i>

                </a>

            </div>

            <div class="table-responsive">

                <table class="table dashboard-table align-middle">

                    <thead>

                        <tr>
                            <th>Transaction</th>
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

                                <td>

                                    <span class="transaction-number">
                                        {{ $transaction->transaction_number }}
                                    </span>

                                </td>

                                <td>
                                    {{ $transaction->user?->name ?? '-' }}
                                </td>

                                <td>
                                    {{ $transaction->outlet?->outlet_name ?? '-' }}
                                </td>

                                <td>
                                    {{ $transaction->transaction_date?->format('d M Y') }}
                                </td>

                                <td>

                                    <span class="amount">
                                        RM {{ number_format($transaction->total_amount, 2) }}
                                    </span>

                                </td>

                                <td>
                                    {{ $transaction->points_earned }}
                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="6" class="empty-state">
                                    No transactions recorded yet.
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </section>

        <!-- RECENT MAINTENANCE -->

        <section class="section-card mb-4">

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

                <div>

                    <div class="section-eyebrow">
                        MAINTENANCE ACTIVITY
                    </div>

                    <h5 class="section-title mb-0">
                        Recent maintenance requests
                    </h5>

                </div>

                <a href="{{ route('admin.maintenance.index') }}"
                   class="btn-custom">

                    View All
                    <i class="bi bi-arrow-right"></i>

                </a>

            </div>

            <div class="table-responsive">

                <table class="table dashboard-table align-middle">

                    <thead>

                        <tr>
                            <th>Request ID</th>
                            <th>Outlet</th>
                            <th>Issue</th>
                            <th>Priority</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($recentMaintenance as $request)

                            <tr>

                                <td>

                                    <span class="transaction-number">
                                        #{{ $request->id }}
                                    </span>

                                </td>

                                <td>
                                    {{ $request->outlet?->outlet_name ?? '-' }}
                                </td>

                                <td>
                                    {{ $request->title }}
                                </td>

                                <td>

                                    <span class="priority-{{ $request->priority }}">

                                        {{ ucfirst($request->priority) }}

                                    </span>

                                </td>

                                <td>

                                    <span class="status-label status-{{ $request->status }}">

                                        {{ ucwords(str_replace('_', ' ', $request->status)) }}

                                    </span>

                                </td>

                                <td>

                                    <a href="{{ route('admin.maintenance.show', $request) }}"
                                       class="btn-custom">

                                        View

                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="6" class="empty-state">
                                    No maintenance requests available.
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </section>

        <!-- FOOTER -->

        <footer class="dashboard-footer">

            <div>
                &copy; {{ date('Y') }}
                ZUS Coffee Integrated Management System.
            </div>

            <div>
                Academic prototype developed for educational purposes.
                Not officially affiliated with ZUS Coffee.
            </div>

        </footer>

    </div>

</main>

<!-- CHARTS -->

<script>

    const monthlySales = @json($monthlySales);

    const salesCanvas = document.getElementById('salesChart');

    const maintenanceCanvas = document.getElementById('maintenanceChart');

    if (typeof Chart !== 'undefined') {

        Chart.defaults.font.family = "'DM Sans', Arial, sans-serif";
        Chart.defaults.font.size = 12;
        Chart.defaults.color = '#68717C';

        // Monthly Sales Chart

        if (salesCanvas) {

            new Chart(salesCanvas, {

                type: 'bar',

                data: {

                    labels: monthlySales.map(item =>
                        String(item.month).padStart(2, '0')
                        + '/' + item.year
                    ),

                    datasets: [{

                        label: 'Sales (RM)',

                        data: monthlySales.map(item =>
                            Number(item.total)
                        ),

                        backgroundColor: '#00205B',

                        hoverBackgroundColor: '#001638',

                        borderRadius: 2,

                        maxBarThickness: 55

                    }]

                },

                options: {

                    responsive: true,

                    maintainAspectRatio: false,

                    plugins: {

                        legend: {
                            display: false
                        },

                        tooltip: {

                            callbacks: {

                                label: function(context) {

                                    return 'Sales: RM '
                                        + Number(context.raw).toFixed(2);

                                }

                            }

                        }

                    },

                    scales: {

                        x: {

                            grid: {
                                display: false
                            }

                        },

                        y: {

                            beginAtZero: true,

                            grid: {
                                color: '#E7E8E5'
                            },

                            ticks: {

                                callback: function(value) {
                                    return 'RM ' + value;
                                }

                            }

                        }

                    }

                }

            });

        }

        // Maintenance Status Chart

        if (maintenanceCanvas) {

            new Chart(maintenanceCanvas, {

                type: 'doughnut',

                data: {

                    labels: [
                        'Pending',
                        'Approved',
                        'In Progress',
                        'Resolved'
                    ],

                    datasets: [{

                        data: [
                            @json($pendingMaintenance),
                            @json($approvedMaintenance),
                            @json($inProgressMaintenance),
                            @json($resolvedMaintenance)
                        ],

                        backgroundColor: [
                            '#D9A441',
                            '#00205B',
                            '#5797BD',
                            '#418361'
                        ],

                        borderColor: '#FFFFFF',

                        borderWidth: 3,

                        hoverOffset: 5

                    }]

                },

                options: {

                    responsive: true,

                    maintainAspectRatio: false,

                    cutout: '68%',

                    plugins: {

                        legend: {

                            position: 'bottom',

                            labels: {

                                usePointStyle: true,

                                padding: 18,

                                boxWidth: 8,

                                font: {
                                    size: 11
                                }

                            }

                        }

                    }

                }

            });

        }

    } else {

        [salesCanvas, maintenanceCanvas]
            .filter(Boolean)
            .forEach(canvas => {

                canvas.parentElement.textContent =
                    'Chart unavailable. Check your internet connection.';

            });

    }

</script>

</body>
</html>
