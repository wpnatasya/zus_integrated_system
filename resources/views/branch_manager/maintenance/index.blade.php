<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Maintenance Reports | ZUS Coffee</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/zus-theme.css') }}">

    <link rel="icon" href="{{ asset('images/zus-logo.png') }}">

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

        /* BANNER */

        .maintenance-banner {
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
            font-weight: 500;
            text-decoration: none;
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

        /* SUMMARY CARDS */

        .summary-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 2px;
            padding: 24px;
            height: 100%;
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .summary-icon {
            width: 48px;
            height: 48px;
            background: var(--light-blue);
            color: var(--navy);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
            flex-shrink: 0;
        }

        .summary-icon.amber {
            background: #FFF3D6;
            color: #926300;
        }

        .summary-icon.green {
            background: #E6F2E9;
            color: #28734A;
        }

        .summary-label {
            color: var(--muted);
            font-size: 12px;
            margin-bottom: 6px;
        }

        .summary-value {
            color: var(--navy);
            font-size: 28px;
            font-weight: 600;
            letter-spacing: -0.5px;
        }

        .summary-caption {
            color: var(--muted);
            font-size: 11px;
            margin-top: 5px;
        }

        /* MAINTENANCE RECORDS */

        .report-panel {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 2px;
            padding: 25px;
            margin-top: 30px;
        }

        .record-count {
            background: var(--light-blue);
            color: var(--navy);
            padding: 8px 12px;
            font-size: 12px;
            border-radius: 2px;
        }

        .table {
            margin-bottom: 0;
        }

        .table thead th {
            background: var(--navy) !important;
            color: var(--cream) !important;
            padding: 16px;
            font-size: 11px;
            font-weight: 500;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            white-space: nowrap;
            border: none;
        }

        .table tbody td {
            padding: 20px 16px;
            vertical-align: middle;
            font-size: 13px;
            border-bottom: 1px solid var(--border);
        }

        .table tbody tr:hover td {
            background: var(--cream);
        }

        .report-title {
            color: var(--navy);
            font-weight: 600;
            min-width: 150px;
        }

        .report-reference {
            color: var(--muted);
            font-size: 11px;
            margin-top: 5px;
        }

        .report-date {
            color: var(--muted);
            white-space: nowrap;
        }

        .status-badge,
        .priority-badge {
            display: inline-block;
            padding: 7px 10px;
            font-size: 11px;
            font-weight: 500;
            border-radius: 2px !important;
            white-space: nowrap;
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

        .status-badge.in_progress {
            background: #E0EFF8;
            color: #216B95;
        }

        .status-badge.resolved {
            background: #E6F2E9;
            color: #28734A;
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
            gap: 7px;
            padding: 9px 12px;
            border: 1px solid var(--navy);
            color: var(--navy);
            border-radius: 2px;
            text-decoration: none;
            font-size: 12px;
            white-space: nowrap;
        }

        .view-btn:hover {
            background: var(--navy);
            color: var(--cream);
        }

        .pagination-area {
            border-top: 1px solid var(--border);
            padding-top: 20px;
            margin-top: 20px;
        }

        /* EMPTY STATE */

        .empty-state {
            text-align: center;
            padding: 45px 20px;
        }

        .empty-state i.empty-icon {
            color: var(--navy);
            font-size: 45px;
        }

        .empty-state h5 {
            color: var(--navy);
            margin-top: 18px;
        }

        .empty-state p {
            color: var(--muted);
            font-size: 13px;
        }

        /* MAINTENANCE WORKFLOW */

        .information-panel {
            background: var(--soft-cream);
            border: 1px solid var(--border);
            padding: 30px;
            margin-top: 30px;
        }

        .workflow-step {
            background: var(--white);
            border: 1px solid var(--border);
            padding: 20px;
            height: 100%;
        }

        .workflow-icon {
            width: 42px;
            height: 42px;
            background: var(--light-blue);
            color: var(--navy);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            margin-bottom: 15px;
        }

        .workflow-number {
            color: var(--muted);
            font-size: 10px;
            letter-spacing: 1px;
            margin-bottom: 8px;
        }

        .workflow-step h6 {
            color: var(--navy);
            font-weight: 600;
            font-size: 14px;
        }

        .workflow-step p {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.8;
            margin-bottom: 0;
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
            .maintenance-banner {
                grid-template-columns: 1fr;
            }

            .banner-content,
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

            .report-panel,
            .information-panel,
            .summary-card {
                padding: 18px;
            }
        }
    </style>
</head>

<body>

@php
    $pageReports = $maintenanceRequests->getCollection();

    $pageOpen = $pageReports->whereIn('status', [
        'pending',
        'approved',
        'in_progress'
    ])->count();

    $pageResolved = $pageReports->where('status', 'resolved')->count();

    $workflowSteps = [
        [
            'bi-hourglass-split',
            'Pending',
            'Your report has been submitted and is awaiting administrator review.'
        ],
        [
            'bi-clipboard-check',
            'Approved',
            'Your maintenance request has been reviewed and approved.'
        ],
        [
            'bi-tools',
            'In Progress',
            'Maintenance work is currently being carried out.'
        ],
        [
            'bi-check-circle',
            'Resolved',
            'The reported maintenance issue has been marked as resolved.'
        ]
    ];
@endphp

<!-- SIDEBAR -->

<aside class="sidebar">

    <div class="sidebar-brand">
        <h2>ZUS COFFEE</h2>
        <p>BRANCH MANAGER PORTAL</p>
    </div>

    <nav aria-label="Branch manager navigation">

        <div class="nav-category">OVERVIEW</div>

        <a href="{{ route('branch-manager.dashboard') }}">
            <i class="bi bi-grid"></i>
            Dashboard
        </a>

        <div class="nav-category">OUTLET OPERATIONS</div>

        <a href="{{ route('branch-manager.maintenance.create') }}">
            <i class="bi bi-plus-circle"></i>
            Submit Maintenance
        </a>

        <a href="{{ route('branch-manager.maintenance.index') }}"
           class="active"
           aria-current="page">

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
                <h4>Maintenance Reports</h4>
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

        <!-- BANNER -->

        <section class="maintenance-banner">

            <div class="banner-content">

                <div class="eyebrow">
                    OUTLET MAINTENANCE MANAGEMENT
                </div>

                <h1>Keep your outlet at its best.</h1>

                <p>
                    Manage your submitted maintenance reports,
                    monitor operational issues and stay informed
                    about the progress of every request.
                </p>

                <a href="{{ route('branch-manager.maintenance.create') }}"
                   class="btn-cream">

                    <i class="bi bi-plus-circle"></i>

                    Submit New Report

                    <i class="bi bi-arrow-right"></i>

                </a>

            </div>

            <div class="banner-visual">

                <i class="bi bi-clipboard-check"></i>

                <span>RELIABLE OUTLET OPERATIONS</span>

            </div>

        </section>

        <!-- ALERTS -->

        @if(session('success'))

            <div class="alert alert-success" role="alert">

                <i class="bi bi-check-circle me-2"></i>

                {{ session('success') }}

            </div>

        @endif

        @if(session('error'))

            <div class="alert alert-danger" role="alert">

                <i class="bi bi-exclamation-circle me-2"></i>

                {{ session('error') }}

            </div>

        @endif

        <!-- REPORT SUMMARY -->

        <section>

            <div class="section-eyebrow">
                YOUR MAINTENANCE RECORDS
            </div>

            <h2 class="section-title">
                Request overview.
            </h2>

            <p class="section-description">
                Review your total submitted reports and the
                maintenance statuses displayed on this page.
            </p>

            <div class="row g-3">

                <div class="col-md-4">

                    <div class="summary-card">

                        <div class="summary-icon">
                            <i class="bi bi-clipboard-list"></i>
                        </div>

                        <div>

                            <div class="summary-label">
                                Total Reports
                            </div>

                            <div class="summary-value">
                                {{ number_format($maintenanceRequests->total()) }}
                            </div>

                            <div class="summary-caption">
                                All matching records
                            </div>

                        </div>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="summary-card">

                        <div class="summary-icon amber">
                            <i class="bi bi-hourglass-split"></i>
                        </div>

                        <div>

                            <div class="summary-label">
                                Open Requests
                            </div>

                            <div class="summary-value">
                                {{ number_format($pageOpen) }}
                            </div>

                            <div class="summary-caption">
                                On this page
                            </div>

                        </div>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="summary-card">

                        <div class="summary-icon green">
                            <i class="bi bi-check-circle"></i>
                        </div>

                        <div>

                            <div class="summary-label">
                                Resolved Requests
                            </div>

                            <div class="summary-value">
                                {{ number_format($pageResolved) }}
                            </div>

                            <div class="summary-caption">
                                On this page
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </section>

        <!-- MAINTENANCE HISTORY -->

        <section class="report-panel">

            <div class="section-eyebrow">
                MAINTENANCE HISTORY
            </div>

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                <h2 class="section-title">
                    My maintenance reports.
                </h2>

                <span class="record-count">

                    {{ number_format($maintenanceRequests->total()) }}

                    {{ $maintenanceRequests->total() === 1 ? 'report' : 'reports' }}

                </span>

            </div>

            <p class="section-description">
                View your submitted reports, maintenance categories,
                priority levels and current request statuses.
            </p>

            <div class="table-responsive">

                <table class="table align-middle">

                    <thead>

                        <tr>
                            <th scope="col">No.</th>
                            <th scope="col">Report Title</th>
                            <th scope="col">Category</th>
                            <th scope="col">Priority</th>
                            <th scope="col">Status</th>
                            <th scope="col">Date Submitted</th>
                            <th scope="col">Action</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($maintenanceRequests as $report)

                            <tr>

                                <td>

                                    {{ $maintenanceRequests->firstItem() + $loop->index }}

                                </td>

                                <td>

                                    <div class="report-title">

                                        {{ $report->title }}

                                    </div>

                                    <div class="report-reference">

                                        Report #{{ $report->id }}

                                    </div>

                                </td>

                                <td>

                                    {{ $report->category->category_name ?? 'N/A' }}

                                </td>

                                <td>

                                    <span class="priority-badge {{ $report->priority }}">

                                        {{ ucfirst($report->priority) }}

                                    </span>

                                </td>

                                <td>

                                    <span class="status-badge {{ $report->status }}">

                                        {{ ucwords(str_replace('_', ' ', $report->status)) }}

                                    </span>

                                </td>

                                <td>

                                    <span class="report-date">

                                        {{ $report->submitted_at?->format('d M Y') ?? $report->created_at?->format('d M Y') ?? 'N/A' }}

                                    </span>

                                </td>

                                <td>

                                    <a href="{{ route('branch-manager.maintenance.show', $report) }}"
                                       class="view-btn">

                                        <i class="bi bi-eye"></i>

                                        View Details

                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="7">

                                    <div class="empty-state">

                                        <i class="bi bi-clipboard-x empty-icon"></i>

                                        <h5>No Maintenance Reports Yet</h5>

                                        <p>
                                            You have not submitted any
                                            maintenance reports yet.
                                        </p>

                                        <a href="{{ route('branch-manager.maintenance.create') }}"
                                           class="btn-navy mt-2">

                                            <i class="bi bi-plus-circle"></i>

                                            Submit Your First Report

                                        </a>

                                    </div>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            @if($maintenanceRequests->hasPages())

                <div class="pagination-area">

                    {{ $maintenanceRequests->links('pagination::bootstrap-5') }}

                </div>

            @endif

        </section>

        <!-- MAINTENANCE WORKFLOW -->

        <section class="information-panel">

            <div class="section-eyebrow">
                UNDERSTANDING YOUR REQUEST
            </div>

            <h2 class="section-title">
                From report to resolution.
            </h2>

            <p class="section-description">
                Understand the different stages of your
                maintenance request.
            </p>

            <div class="row g-3">

                @foreach($workflowSteps as $step)

                    <div class="col-sm-6 col-xl-3">

                        <div class="workflow-step">

                            <div class="workflow-icon">

                                <i class="bi {{ $step[0] }}"></i>

                            </div>

                            <div class="workflow-number">

                                STAGE {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}

                            </div>

                            <h6>{{ $step[1] }}</h6>

                            <p>{{ $step[2] }}</p>

                        </div>

                    </div>

                @endforeach

            </div>

            <a href="{{ route('branch-manager.dashboard') }}"
               class="btn-outline-navy mt-4">

                <i class="bi bi-arrow-left"></i>

                Back to Dashboard

            </a>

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

</body>
</html>