<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Branch Manager Dashboard | ZUS Coffee</title>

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
            --muted: #68717C;
            --border: #DADDDC;
            --light-blue: #E9EEF5;
            --soft-cream: #F0EFE9;
            --sidebar-width: 250px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--cream) !important;
            color: var(--navy) !important;
            font-family: 'DM Sans', Arial, sans-serif !important;
        }

        /* SIDEBAR */

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--navy) !important;
            padding: 30px 18px;
            overflow-y: auto;
            z-index: 1030;
            display: flex;
            flex-direction: column;
        }

        .sidebar-brand {
            padding: 10px 14px 28px;
            border-bottom: 1px solid rgba(255,255,255,0.2);
            margin-bottom: 25px;
        }

        .sidebar-brand h2 {
            color: var(--cream);
            font-size: 27px;
            font-weight: 600;
            letter-spacing: -0.8px;
            margin-bottom: 6px;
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
            letter-spacing: 1.5px;
            padding: 15px 14px 10px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 13px;
            color: #DCE4F0;
            text-decoration: none;
            padding: 13px 14px;
            margin-bottom: 5px;
            border-radius: 2px !important;
            font-size: 13px;
        }

        .sidebar a i {
            font-size: 18px;
            width: 22px;
            flex-shrink: 0;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: rgba(255,255,255,0.12) !important;
            color: var(--cream) !important;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding-top: 35px;
        }

        .logout-btn {
            width: 100%;
            background: transparent;
            border: 1px solid rgba(255,255,255,0.5);
            color: var(--cream);
            padding: 12px;
            border-radius: 2px;
            font-size: 13px;
        }

        .logout-btn:hover {
            background: var(--cream);
            color: var(--navy);
        }

        /* MAIN CONTENT */

        .main {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            min-width: 0;
        }

        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
            padding: 18px 30px;
            border-bottom: 1px solid var(--border);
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
            font-size: 22px;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .header-brand p {
            color: var(--muted);
            font-size: 12px;
            margin: 0;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 13px;
        }

        .profile-icon {
            width: 43px;
            height: 43px;
            background: var(--light-blue);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .main-content {
            padding: 30px;
        }

        /* WELCOME BANNER */

        .welcome-banner {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            background: var(--navy);
            color: var(--cream);
            border-radius: 2px;
            overflow: hidden;
            margin-bottom: 30px;
        }

        .banner-content {
            padding: 40px;
        }

        .eyebrow {
            color: #D5DDEB;
            font-size: 10px;
            letter-spacing: 2px;
            margin-bottom: 15px;
        }

        .banner-content h1 {
            color: var(--cream);
            font-size: clamp(28px, 4vw, 42px);
            font-weight: 600;
            letter-spacing: -1px;
            line-height: 1.2;
            margin-bottom: 15px;
            overflow-wrap: anywhere;
        }

        .banner-content p {
            color: #D5DDEB;
            font-size: 14px;
            line-height: 1.8;
            margin-bottom: 25px;
        }

        .banner-visual {
            background: var(--dark-navy);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 35px;
        }

        .banner-visual i {
            font-size: 85px;
            color: var(--cream);
            margin-bottom: 20px;
        }

        .banner-visual span {
            color: #D5DDEB;
            font-size: 11px;
            letter-spacing: 2px;
            text-align: center;
        }

        .btn-cream,
        .btn-navy,
        .btn-outline-navy {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 12px 18px;
            border-radius: 2px;
            font-size: 13px;
            text-decoration: none;
            font-weight: 500;
        }

        .btn-cream {
            background: var(--cream);
            color: var(--navy);
            border: 1px solid var(--cream);
        }

        .btn-cream:hover {
            background: transparent;
            color: var(--cream);
        }

        .btn-navy {
            background: var(--navy);
            color: var(--cream);
            border: 1px solid var(--navy);
        }

        .btn-navy:hover {
            background: var(--dark-navy);
            color: var(--cream);
        }

        .btn-outline-navy {
            background: transparent;
            color: var(--navy);
            border: 1px solid var(--navy);
        }

        .btn-outline-navy:hover {
            background: var(--navy);
            color: var(--cream);
        }

        /* SECTION HEADINGS */

        .section-eyebrow {
            color: var(--muted);
            font-size: 10px;
            letter-spacing: 1.5px;
            margin-bottom: 8px;
        }

        .section-title {
            color: var(--navy);
            font-size: 25px;
            font-weight: 600;
            letter-spacing: -0.5px;
            margin-bottom: 10px;
        }

        .section-description {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
            margin-bottom: 25px;
        }

        .dashboard-panel {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 2px;
            padding: 25px;
            height: 100%;
        }

        .panel-title {
            color: var(--navy);
            font-size: 19px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        /* ASSIGNED OUTLET */

        .outlet-panel {
            background: var(--white);
            border: 1px solid var(--border);
            border-left: 4px solid var(--navy);
            padding: 28px;
            margin-bottom: 35px;
        }

        .outlet-icon {
            width: 65px;
            height: 65px;
            background: var(--light-blue);
            color: var(--navy);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            flex-shrink: 0;
        }

        .outlet-title {
            color: var(--navy);
            font-size: 23px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .outlet-detail {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
            margin-bottom: 5px;
        }

        .outlet-status {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 13px;
            font-size: 12px;
            font-weight: 500;
            border-radius: 2px;
        }

        .outlet-active {
            background: #E6F2E9;
            color: #28734A;
        }

        .outlet-inactive {
            background: #E9EBEE;
            color: #68717C;
        }

        /* STATISTICS */

        .stat-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 2px !important;
            box-shadow: none !important;
            padding: 25px;
            height: 100%;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            background: var(--light-blue);
            color: var(--navy);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
            margin-bottom: 18px;
            border-radius: 2px;
        }

        .stat-icon.amber {
            background: #FFF3D6;
            color: #926300;
        }

        .stat-icon.green {
            background: #E6F2E9;
            color: #28734A;
        }

        .stat-icon.blue {
            background: #E0EFF8;
            color: #216B95;
        }

        .stat-icon.red {
            background: #FCE9E7;
            color: #A33B3B;
        }

        .stat-value {
            color: var(--navy);
            font-size: 32px;
            font-weight: 600;
            letter-spacing: -0.8px;
            margin-bottom: 7px;
        }

        .stat-label {
            color: var(--muted);
            font-size: 13px;
            margin: 0;
        }

        /* ANALYTICS */

        .chart-wrap {
            position: relative;
            height: 290px;
            width: 100%;
        }

        .resolution-value {
            color: var(--navy);
            font-size: 48px;
            font-weight: 600;
            letter-spacing: -1.5px;
            margin: 20px 0 15px;
        }

        .resolution-progress {
            height: 10px;
            background: var(--light-blue);
            border-radius: 2px;
            margin-bottom: 15px;
        }

        .resolution-progress .progress-bar {
            background: #28734A !important;
        }

        .quick-actions {
            border-top: 1px solid var(--border);
            margin-top: 30px;
            padding-top: 25px;
        }

        .action-link {
            display: flex;
            align-items: center;
            gap: 13px;
            border: 1px solid var(--border);
            padding: 15px;
            color: var(--navy);
            text-decoration: none;
            font-size: 13px;
            margin-top: 12px;
        }

        .action-link:hover {
            background: var(--navy);
            color: var(--cream);
            border-color: var(--navy);
        }

        .action-link i {
            font-size: 18px;
        }

        /* MAINTENANCE TABLE */

        .table {
            margin-bottom: 0;
        }

        .table thead th {
            background: var(--navy) !important;
            color: var(--cream) !important;
            padding: 15px;
            font-size: 11px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            white-space: nowrap;
            border: none;
        }

        .table tbody td {
            padding: 18px 15px;
            vertical-align: middle;
            font-size: 13px;
            border-bottom: 1px solid var(--border);
        }

        .table tbody tr:hover td {
            background: var(--cream);
        }

        .request-id {
            color: var(--navy);
            font-weight: 600;
            white-space: nowrap;
        }

        .issue-title {
            color: var(--navy);
            font-weight: 500;
            min-width: 140px;
        }

        .status-badge,
        .priority-badge {
            display: inline-block;
            padding: 7px 10px;
            font-size: 11px;
            font-weight: 500;
            border-radius: 2px !important;
            white-space: nowrap;
        }

        .status-badge {
            background: #E9EBEE;
            color: #68717C;
        }

        .status-badge.pending {
            background: #FFF3D6;
            color: #926300;
        }

        .status-badge.approved {
            background: #E9EEF5;
            color: var(--navy);
        }

        .status-badge.in-progress {
            background: #E0EFF8;
            color: #216B95;
        }

        .status-badge.resolved {
            background: #E6F2E9;
            color: #28734A;
        }

        .priority-badge {
            background: #E9EBEE;
            color: #68717C;
        }

        .priority-badge.low {
            background: #E6F2E9;
            color: #28734A;
        }

        .priority-badge.medium {
            background: #FFF3D6;
            color: #926300;
        }

        .priority-badge.high,
        .priority-badge.urgent {
            background: #FCE9E7;
            color: #A33B3B;
        }

        .view-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border: 1px solid var(--border);
            padding: 8px 12px;
            color: var(--navy);
            font-size: 12px;
            text-decoration: none;
            border-radius: 2px;
        }

        .view-btn:hover {
            background: var(--navy);
            color: var(--cream);
        }

        /* ADMINISTRATOR UPDATES */

        .update-item {
            display: flex;
            align-items: flex-start;
            gap: 18px;
            border-bottom: 1px solid var(--border);
            padding: 22px 0;
        }

        .update-item:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .update-icon {
            width: 43px;
            height: 43px;
            background: var(--light-blue);
            color: var(--navy);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
            flex-shrink: 0;
        }

        .update-content {
            min-width: 0;
            flex: 1;
        }

        .update-title {
            color: var(--navy);
            font-size: 15px;
            font-weight: 600;
            text-decoration: none;
            overflow-wrap: anywhere;
        }

        .update-title:hover {
            text-decoration: underline;
        }

        .update-meta {
            color: var(--muted);
            font-size: 11px;
            margin-top: 6px;
        }

        .status-transition {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 12px;
        }

        .update-remarks {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
            margin-top: 10px;
            margin-bottom: 0;
            overflow-wrap: anywhere;
        }

        /* EMPTY STATES */

        .empty-state {
            text-align: center;
            padding: 40px 15px;
            color: var(--muted);
            font-size: 13px;
        }

        .empty-state i {
            color: var(--navy);
            font-size: 40px;
            display: block;
            margin-bottom: 15px;
        }

        /* FOOTER */

        .page-footer {
            border-top: 1px solid var(--border);
            text-align: center;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.9;
            padding: 25px 15px;
            margin-top: 45px;
        }

        /* RESPONSIVE DESIGN */

        @media (max-width: 991px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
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
                padding: 10px 12px;
                font-size: 12px;
            }

            .sidebar-bottom {
                padding-top: 20px;
            }

            .logout-btn {
                max-width: 180px;
            }

            .main {
                margin-left: 0;
            }
        }

        @media (max-width: 767px) {
            .welcome-banner {
                grid-template-columns: 1fr;
            }

            .banner-content {
                padding: 30px;
            }

            .banner-visual {
                padding: 30px;
            }
        }

        @media (max-width: 576px) {
            .page-header {
                padding: 15px;
            }

            .header-logo {
                width: 65px;
                height: 65px;
            }

            .header-brand h4 {
                font-size: 18px;
            }

            .main-content {
                padding: 15px;
            }

            .dashboard-panel,
            .outlet-panel,
            .stat-card {
                padding: 20px;
            }

            .chart-wrap {
                height: 250px;
            }
        }
    </style>
</head>

<body>

@php
    $maintenanceStats = [
        ['bi-clipboard-list', 'Total Requests', $totalMaintenance, ''],
        ['bi-hourglass-split', 'Pending Requests', $pendingMaintenance, 'amber'],
        ['bi-clipboard-check', 'Approved Requests', $approvedMaintenance, ''],
        ['bi-tools', 'In Progress', $inProgressMaintenance, 'blue'],
        ['bi-check-circle', 'Resolved Requests', $resolvedMaintenance, 'green'],
        ['bi-exclamation-triangle', 'Open High Priority Issues', $highPriorityMaintenance, 'red']
    ];

    $displayResolutionRate = max(0, min(100, $resolutionRate));
@endphp

<!-- SIDEBAR -->

<aside class="sidebar">

    <div class="sidebar-brand">
        <h2>ZUS COFFEE</h2>
        <p>BRANCH MANAGER PORTAL</p>
    </div>

    <nav aria-label="Branch manager navigation">

        <div class="nav-category">OVERVIEW</div>

        <a href="{{ route('branch-manager.dashboard') }}"
           class="active"
           aria-current="page">

            <i class="bi bi-grid"></i>
            Dashboard

        </a>

        <div class="nav-category">OUTLET OPERATIONS</div>

        <a href="{{ route('branch-manager.maintenance.create') }}">
            <i class="bi bi-plus-circle"></i>
            Submit Maintenance
        </a>

        <a href="{{ route('branch-manager.maintenance.index') }}">
            <i class="bi bi-tools"></i>
            Maintenance Reports
        </a>

        <a href="{{ route('branch-manager.maintenance.index') }}">
            <i class="bi bi-clock-history"></i>
            Request History
        </a>

        <div class="nav-category">ACCOUNT</div>

        <a href="{{ url('/') }}">
            <i class="bi bi-house"></i>
            Back to Homepage
        </a>

    </nav>

    <div class="sidebar-bottom">

        <form action="{{ route('logout') }}" method="POST">

            @csrf

            <button type="submit" class="logout-btn">
                <i class="bi bi-box-arrow-right me-2"></i>
                Sign Out
            </button>

        </form>

    </div>

</aside>

<!-- MAIN CONTENT -->

<main class="main">

    <header class="page-header">

        <div class="header-brand">

            <img src="{{ asset('images/zus-logo.png') }}"
                 alt="ZUS Coffee Logo"
                 class="header-logo">

            <div>
                <h4>Branch Manager Dashboard</h4>
                <p>ZUS Coffee Integrated Management System.</p>
            </div>

        </div>

        <div class="profile">

            <div class="profile-icon">
                <i class="bi bi-person"></i>
            </div>

            <div>

                <strong>{{ Auth::user()->name }}</strong>

                <div class="text-muted small">
                    Branch Manager
                </div>

            </div>

        </div>

    </header>

    <div class="main-content">

        <!-- WELCOME BANNER -->

        <section class="welcome-banner">

            <div class="banner-content">

                <div class="eyebrow">
                    OUTLET OPERATIONS MANAGEMENT
                </div>

                <h1>Welcome, {{ Auth::user()->name }}.</h1>

                <p>
                    Keep your outlet running smoothly.
                    Monitor maintenance activities, report operational
                    issues and stay connected with your administrator.
                </p>

                <a href="{{ route('branch-manager.maintenance.create') }}"
                   class="btn-cream">

                    <i class="bi bi-plus-circle"></i>

                    Submit New Request

                    <i class="bi bi-arrow-right"></i>

                </a>

            </div>

            <div class="banner-visual">

                <i class="bi bi-shop"></i>

                <span>EXCELLENCE IN EVERY OUTLET</span>

            </div>

        </section>

        <!-- ASSIGNED OUTLET -->

        <section class="outlet-panel">

            <div class="section-eyebrow">
                YOUR ASSIGNED OUTLET
            </div>

            @if($outlet)

                <div class="d-flex align-items-start justify-content-between flex-wrap gap-3">

                    <div class="d-flex align-items-start gap-3">

                        <div class="outlet-icon">
                            <i class="bi bi-shop"></i>
                        </div>

                        <div>

                            <h2 class="outlet-title">
                                {{ $outlet->outlet_name }}
                            </h2>

                            <p class="outlet-detail">

                                <i class="bi bi-upc me-1"></i>

                                Outlet Code: {{ $outlet->outlet_code }}

                            </p>

                            <p class="outlet-detail">

                                <i class="bi bi-geo-alt me-1"></i>

                                {{ $outlet->address }},
                                {{ $outlet->city }},
                                {{ $outlet->state }}

                            </p>

                        </div>

                    </div>

                    <span class="outlet-status {{ $outlet->status === 'active' ? 'outlet-active' : 'outlet-inactive' }}">

                        <i class="bi {{ $outlet->status === 'active' ? 'bi-check-circle' : 'bi-info-circle' }}"></i>

                        {{ ucfirst($outlet->status) }}

                    </span>

                </div>

            @else

                <div class="d-flex align-items-center gap-3">

                    <div class="outlet-icon">
                        <i class="bi bi-exclamation-circle"></i>
                    </div>

                    <div>

                        <h5>No Outlet Assigned</h5>

                        <p class="outlet-detail mb-0">
                            Please contact your administrator
                            to assign an outlet to your account.
                        </p>

                    </div>

                </div>

            @endif

        </section>

        <!-- MAINTENANCE STATISTICS -->

        <section class="mb-4">

            <div class="section-eyebrow">
                OUTLET PERFORMANCE
            </div>

            <h2 class="section-title">
                Maintenance overview.
            </h2>

            <p class="section-description">
                Monitor the current status of your maintenance requests
                and outstanding operational issues.
            </p>

            <div class="row g-3">

                @foreach($maintenanceStats as $stat)

                    <div class="col-sm-6 col-xl-4">

                        <div class="stat-card">

                            <div class="stat-icon {{ $stat[3] }}">

                                <i class="bi {{ $stat[0] }}"></i>

                            </div>

                            <div class="stat-value">
                                {{ number_format($stat[2]) }}
                            </div>

                            <p class="stat-label">
                                {{ $stat[1] }}
                            </p>

                        </div>

                    </div>

                @endforeach

            </div>

        </section>

        <!-- MAINTENANCE ANALYTICS -->

        <section class="mt-5 mb-4">

            <div class="section-eyebrow">
                OPERATIONAL ANALYTICS
            </div>

            <h2 class="section-title">
                Track your progress.
            </h2>

            <p class="section-description">
                Understand maintenance performance and
                monitor request resolution.
            </p>

            <div class="row g-3">

                <div class="col-lg-6">

                    <div class="dashboard-panel">

                        <h3 class="panel-title">
                            Maintenance Status Overview
                        </h3>

                        <p class="text-muted small mb-4">
                            Distribution of maintenance requests by status.
                        </p>

                        @if($totalMaintenance > 0)

                            <div class="chart-wrap">

                                <canvas id="maintenanceChart"
                                        aria-label="Maintenance status chart"
                                        role="img">
                                </canvas>

                            </div>

                            <p id="chartFallback"
                               class="empty-state"
                               hidden>

                                Chart unavailable. Please refer to
                                the maintenance statistics above.

                            </p>

                        @else

                            <div class="empty-state">

                                <i class="bi bi-pie-chart"></i>

                                No maintenance requests to chart yet.

                            </div>

                        @endif

                    </div>

                </div>

                <div class="col-lg-6">

                    <div class="dashboard-panel">

                        <h3 class="panel-title">
                            Maintenance Resolution Rate
                        </h3>

                        <p class="text-muted small">
                            Percentage of maintenance requests resolved.
                        </p>

                        <div class="resolution-value">
                            {{ $displayResolutionRate }}%
                        </div>

                        <div class="progress resolution-progress"
                             role="progressbar"
                             aria-label="Maintenance resolution rate"
                             aria-valuenow="{{ $displayResolutionRate }}"
                             aria-valuemin="0"
                             aria-valuemax="100">

                            <div class="progress-bar"
                                 style="width: {{ $displayResolutionRate }}%">
                            </div>

                        </div>

                        <p class="text-muted small">

                            {{ number_format($resolvedMaintenance) }}
                            out of
                            {{ number_format($totalMaintenance) }}
                            requests resolved.

                        </p>

                        <div class="quick-actions">

                            <h3 class="panel-title">
                                Quick Actions
                            </h3>

                            <a class="action-link"
                               href="{{ route('branch-manager.maintenance.create') }}">

                                <i class="bi bi-plus-circle"></i>

                                Submit Maintenance

                                <i class="bi bi-arrow-right ms-auto"></i>

                            </a>

                            <a class="action-link"
                               href="{{ route('branch-manager.maintenance.index') }}">

                                <i class="bi bi-clipboard-list"></i>

                                View All Requests

                                <i class="bi bi-arrow-right ms-auto"></i>

                            </a>

                        </div>

                    </div>

                </div>

            </div>

        </section>

        <!-- RECENT MAINTENANCE REPORTS -->

        <section class="dashboard-panel mt-4">

            <div class="section-eyebrow">
                RECENT OUTLET ACTIVITIES
            </div>

            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">

                <h2 class="section-title">
                    Recent maintenance reports.
                </h2>

                <a href="{{ route('branch-manager.maintenance.index') }}"
                   class="btn-navy">

                    View All

                    <i class="bi bi-arrow-right"></i>

                </a>

            </div>

            <p class="section-description">
                Review your latest submitted maintenance requests
                and their current progress.
            </p>

            <div class="table-responsive">

                <table class="table align-middle">

                    <thead>

                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Issue</th>
                            <th scope="col">Category</th>
                            <th scope="col">Priority</th>
                            <th scope="col">Status</th>
                            <th scope="col">Action</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($recentMaintenance as $request)

                            <tr>

                                <td>

                                    <span class="request-id">
                                        #{{ $request->id }}
                                    </span>

                                </td>

                                <td>

                                    <div class="issue-title">
                                        {{ $request->title }}
                                    </div>

                                </td>

                                <td>
                                    {{ $request->category?->category_name ?? 'Uncategorized' }}
                                </td>

                                <td>

                                    <span class="priority-badge {{ $request->priority }}">

                                        {{ ucfirst($request->priority) }}

                                    </span>

                                </td>

                                <td>

                                    <span class="status-badge {{ str_replace('_', '-', $request->status) }}">

                                        {{ ucwords(str_replace('_', ' ', $request->status)) }}

                                    </span>

                                </td>

                                <td>

                                    <a class="view-btn"
                                       href="{{ route('branch-manager.maintenance.show', $request->id) }}">

                                        <i class="bi bi-eye"></i>

                                        View

                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="6">

                                    <div class="empty-state">

                                        <i class="bi bi-clipboard"></i>

                                        <h6>No Maintenance Reports Yet</h6>

                                        <p class="mb-0">
                                            Your submitted maintenance
                                            reports will appear here.
                                        </p>

                                    </div>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </section>

        <!-- ADMINISTRATOR UPDATES -->

        <section class="dashboard-panel mt-4">

            <div class="section-eyebrow">
                COMMUNICATION AND PROGRESS
            </div>

            <h2 class="section-title">
                Latest administrator updates.
            </h2>

            <p class="section-description">
                Stay informed about maintenance status changes
                and administrator remarks.
            </p>

            @forelse($recentUpdates as $update)

                <article class="update-item">

                    <div class="update-icon">
                        <i class="bi bi-clock-history"></i>
                    </div>

                    <div class="update-content">

                        <a class="update-title"
                           href="{{ route('branch-manager.maintenance.show', $update->maintenance_request_id) }}">

                            {{ $update->maintenanceRequest?->title ?? 'Maintenance request' }}

                        </a>

                        <div class="update-meta">

                            {{ $update->updatedBy?->name ?? 'Administrator' }}

                            |

                            {{ $update->created_at?->format('d M Y, h:i A') }}

                        </div>

                        <div class="status-transition">

                            <span class="status-badge {{ str_replace('_', '-', $update->old_status ?? '') }}">

                                {{ ucwords(str_replace('_', ' ', $update->old_status ?? '')) ?: 'Not specified' }}

                            </span>

                            <i class="bi bi-arrow-right text-muted"></i>

                            <span class="status-badge {{ str_replace('_', '-', $update->new_status ?? '') }}">

                                {{ ucwords(str_replace('_', ' ', $update->new_status ?? '')) ?: 'Not specified' }}

                            </span>

                        </div>

                        <p class="update-remarks">

                            {{ $update->remarks ?: 'No additional remarks.' }}

                        </p>

                    </div>

                </article>

            @empty

                <div class="empty-state">

                    <i class="bi bi-chat-square-text"></i>

                    <h6>No Administrator Updates Yet</h6>

                    <p class="mb-0">
                        Maintenance status changes and remarks
                        will appear here.
                    </p>

                </div>

            @endforelse

        </section>

        <!-- FOOTER -->

        <footer class="page-footer">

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

<!-- MAINTENANCE CHART -->

<script>

    const chart = document.getElementById('maintenanceChart');

    if (chart) {

        if (typeof Chart !== 'undefined') {

            new Chart(chart, {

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
                            '#E5A63B',
                            '#00205B',
                            '#5295BF',
                            '#28734A'
                        ],

                        borderWidth: 3,
                        borderColor: '#FFFFFF',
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

                                color: '#68717C',
                                padding: 18,
                                usePointStyle: true,

                                font: {
                                    family: 'DM Sans',
                                    size: 12
                                }

                            }

                        },

                        tooltip: {

                            callbacks: {

                                label: function(context) {

                                    return context.label + ': '
                                        + context.raw + ' requests';

                                }

                            }

                        }

                    }

                }

            });

        } else {

            chart.parentElement.hidden = true;

            document.getElementById('chartFallback').hidden = false;

        }

    }

</script>

</body>
</html>
