<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Maintenance Details | ZUS Coffee</title>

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

        /* REPORT BANNER */

        .report-banner {
            display: grid;
            grid-template-columns: 1.6fr 1fr;
            background: var(--navy);
            color: var(--cream);
            border-radius: 2px;
            overflow: hidden;
            margin-bottom: 30px;
        }

        .banner-content {
            padding: 40px;
            min-width: 0;
        }

        .eyebrow {
            color: #D5DDEB;
            font-size: 10px;
            letter-spacing: 2px;
            margin-bottom: 15px;
        }

        .banner-content h1 {
            color: var(--cream);
            font-size: clamp(26px, 4vw, 40px);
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

        .banner-status {
            background: var(--dark-navy);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 35px;
            text-align: center;
        }

        .banner-status i.status-icon {
            font-size: 65px;
            color: var(--cream);
            margin-bottom: 18px;
        }

        .banner-status-label {
            color: #D5DDEB;
            font-size: 10px;
            letter-spacing: 2px;
            margin-bottom: 15px;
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

        /* CONTENT PANELS */

        .report-panel {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 2px;
            padding: 28px;
            margin-bottom: 25px;
        }

        .section-eyebrow {
            color: var(--muted);
            font-size: 10px;
            letter-spacing: 1.5px;
            margin-bottom: 8px;
        }

        .section-title {
            color: var(--navy);
            font-size: 24px;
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

        /* STATUS AND PRIORITY */

        .status-badge,
        .priority-badge {
            display: inline-block;
            padding: 8px 12px;
            font-size: 12px;
            font-weight: 600;
            border-radius: 2px !important;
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

        .priority-badge.high {
            background: #FCE9E7;
            color: #A33B3B;
        }

        .priority-badge.urgent {
            background: #F9DEDA;
            color: #8B2525;
        }

        /* PROGRESS TRACKER */

        .progress-tracker {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
            margin-top: 25px;
        }

        .tracker-step {
            border: 1px solid var(--border);
            background: var(--cream);
            padding: 20px 12px;
            text-align: center;
            position: relative;
        }

        .tracker-icon {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: #E5E7EA;
            color: var(--muted);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 21px;
        }

        .tracker-step.completed {
            background: #F1F7F2;
            border-color: #C9DFCE;
        }

        .tracker-step.completed .tracker-icon {
            background: #28734A;
            color: white;
        }

        .tracker-step.current {
            background: var(--light-blue);
            border: 2px solid var(--navy);
        }

        .tracker-step.current .tracker-icon {
            background: var(--navy);
            color: white;
        }

        .tracker-step.current.resolved-step {
            background: #E6F2E9;
            border-color: #28734A;
        }

        .tracker-step.current.resolved-step .tracker-icon {
            background: #28734A;
        }

        .tracker-step h6 {
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .tracker-step p {
            color: var(--muted);
            font-size: 11px;
            line-height: 1.6;
            margin-bottom: 0;
        }

        .tracker-label {
            font-size: 10px;
            color: var(--muted);
            margin-top: 12px;
        }

        /* REPORT DETAILS */

        .detail-item {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            padding: 18px 0;
            border-bottom: 1px solid var(--border);
            height: 100%;
        }

        .detail-icon {
            width: 40px;
            height: 40px;
            background: var(--light-blue);
            color: var(--navy);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }

        .detail-label {
            color: var(--muted);
            font-size: 11px;
            margin-bottom: 7px;
        }

        .detail-value {
            color: var(--navy);
            font-size: 14px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .description-box {
            background: var(--cream);
            border: 1px solid var(--border);
            padding: 20px;
            margin-top: 25px;
        }

        .description-box h6 {
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 12px;
        }

        .description-box p {
            color: var(--navy);
            font-size: 13px;
            line-height: 1.9;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
            margin-bottom: 0;
        }

        /* SUPPORTING PHOTO */

        .report-image {
            display: block;
            width: 100%;
            max-height: 380px;
            object-fit: contain;
            background: var(--soft-cream);
            border: 1px solid var(--border);
        }

        .empty-photo {
            text-align: center;
            background: var(--cream);
            border: 1px dashed var(--border);
            padding: 35px 20px;
        }

        .empty-photo i {
            font-size: 35px;
            color: var(--muted);
        }

        .empty-photo p {
            color: var(--muted);
            font-size: 12px;
            margin: 12px 0 0;
        }

        /* UPDATE TIMELINE */

        .timeline {
            position: relative;
            padding-left: 25px;
        }

        .timeline-item {
            position: relative;
            padding-left: 25px;
            padding-bottom: 25px;
            border-left: 2px solid var(--border);
        }

        .timeline-item:last-child {
            padding-bottom: 0;
            border-left-color: transparent;
        }

        .timeline-marker {
            position: absolute;
            top: 5px;
            left: -14px;
            width: 26px;
            height: 26px;
            border-radius: 50%;
            background: var(--navy);
            color: var(--cream);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
        }

        .timeline-content {
            background: var(--cream);
            border: 1px solid var(--border);
            padding: 20px;
        }

        .timeline-date {
            color: var(--muted);
            font-size: 11px;
            margin-bottom: 12px;
        }

        .status-transition {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 15px;
        }

        .updated-by {
            color: var(--muted);
            font-size: 12px;
            margin-bottom: 12px;
        }

        .remarks-box {
            background: var(--white);
            border-left: 3px solid var(--navy);
            padding: 15px;
        }

        .remarks-box h6 {
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .remarks-box p {
            font-size: 13px;
            line-height: 1.8;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
            margin-bottom: 0;
        }

        .empty-history {
            text-align: center;
            padding: 35px 15px;
            color: var(--muted);
        }

        .empty-history i {
            font-size: 38px;
            color: var(--navy);
        }

        .empty-history h6 {
            color: var(--navy);
            margin-top: 15px;
        }

        .empty-history p {
            font-size: 13px;
            margin-bottom: 0;
        }

        /* INFORMATION PANEL */

        .notice-panel {
            background: var(--navy);
            color: var(--cream);
            padding: 25px;
            margin-bottom: 25px;
        }

        .notice-panel i {
            font-size: 28px;
        }

        .notice-panel h5 {
            color: var(--cream);
            font-size: 17px;
            margin: 15px 0 10px;
        }

        .notice-panel p {
            color: #D5DDEB;
            font-size: 12px;
            line-height: 1.9;
            margin-bottom: 0;
        }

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
            .report-banner {
                grid-template-columns: 1fr;
            }

            .banner-content,
            .banner-status {
                padding: 30px;
            }

            .progress-tracker {
                grid-template-columns: repeat(2, minmax(0, 1fr));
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

            .report-panel {
                padding: 18px;
            }

            .timeline {
                padding-left: 12px;
            }

            .timeline-item {
                padding-left: 18px;
            }

            .timeline-content {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

@php
    $stages = [
        'pending' => [
            'label' => 'Pending',
            'icon' => 'bi-hourglass-split',
            'description' => 'Awaiting administrator review.'
        ],
        'approved' => [
            'label' => 'Approved',
            'icon' => 'bi-clipboard-check',
            'description' => 'Request reviewed and approved.'
        ],
        'in_progress' => [
            'label' => 'In Progress',
            'icon' => 'bi-tools',
            'description' => 'Maintenance work is underway.'
        ],
        'resolved' => [
            'label' => 'Resolved',
            'icon' => 'bi-check-circle',
            'description' => 'Issue marked as resolved.'
        ]
    ];

    $stageKeys = array_keys($stages);

    $currentStage = array_search(
        $maintenanceRequest->status,
        $stageKeys,
        true
    );

    $currentStatusLabel = ucwords(
        str_replace('_', ' ', $maintenanceRequest->status)
    );

    $currentStatusIcon =
        $stages[$maintenanceRequest->status]['icon']
        ?? 'bi-info-circle';

    $updates = $maintenanceRequest->updates
        ->sortByDesc('created_at');

    $submittedDate =
        $maintenanceRequest->submitted_at?->format('d M Y, h:i A')
        ?? $maintenanceRequest->created_at?->format('d M Y, h:i A')
        ?? 'N/A';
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
           class="active">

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
                <h4>Maintenance Details</h4>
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

        <!-- REPORT BANNER -->

        <section class="report-banner">

            <div class="banner-content">

                <div class="eyebrow">

                    MAINTENANCE REPORT #{{ $maintenanceRequest->id }}

                </div>

                <h1>{{ $maintenanceRequest->title }}</h1>

                <p>
                    Track your maintenance request, review
                    submitted information and stay informed
                    about administrator updates.
                </p>

                <a href="{{ route('branch-manager.maintenance.index') }}"
                   class="btn-cream">

                    <i class="bi bi-arrow-left"></i>

                    Back to Maintenance Reports

                </a>

            </div>

            <div class="banner-status">

                <i class="bi {{ $currentStatusIcon }} status-icon"></i>

                <div class="banner-status-label">
                    CURRENT REPORT STATUS
                </div>

                <span class="status-badge {{ $maintenanceRequest->status }}">

                    {{ $currentStatusLabel }}

                </span>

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

        @if($errors->any())

            <div class="alert alert-danger" role="alert">

                <strong>Please review the following:</strong>

                <ul class="mb-0 mt-2">

                    @foreach($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif

        <!-- PROGRESS TRACKER -->

        <section class="report-panel">

            <div class="section-eyebrow">
                REQUEST PROGRESS
            </div>

            <h2 class="section-title">
                From report to resolution.
            </h2>

            <p class="section-description">
                Follow the standard maintenance workflow.
                Your current report status is highlighted below.
            </p>

            <div class="progress-tracker">

                @foreach($stages as $key => $stage)

                    @php
                        $isCurrent =
                            $maintenanceRequest->status === $key;

                        $wasRecorded = $updates->contains(
                            fn($update) =>
                                $update->new_status === $key
                                || $update->old_status === $key
                        );

                        $isCompleted =
                            $currentStage !== false
                            && $loop->index < $currentStage
                            && ($wasRecorded || $key === 'pending');

                        $stepClass = $isCurrent
                            ? 'current'
                            : ($isCompleted ? 'completed' : '');
                    @endphp

                    <div class="tracker-step {{ $stepClass }}
                         {{ $key === 'resolved' ? 'resolved-step' : '' }}"
                         @if($isCurrent) aria-current="step" @endif>

                        <div class="tracker-icon">

                            <i class="bi {{ $isCompleted
                                ? 'bi-check-lg'
                                : $stage['icon'] }}"></i>

                        </div>

                        <h6>{{ $stage['label'] }}</h6>

                        <p>{{ $stage['description'] }}</p>

                        <div class="tracker-label">

                            @if($isCurrent)

                                CURRENT STATUS

                            @elseif($isCompleted)

                                PREVIOUS STAGE

                            @else

                                WORKFLOW STAGE

                            @endif

                        </div>

                    </div>

                @endforeach

            </div>

            @if($currentStage === false)

                <p class="text-muted small mt-3 mb-0">

                    This report has a status outside the
                    standard maintenance workflow.

                </p>

            @endif

        </section>

        <div class="row g-4">

            <!-- REPORT INFORMATION -->

            <div class="col-xl-8">

                <section class="report-panel">

                    <div class="section-eyebrow">
                        SUBMITTED INFORMATION
                    </div>

                    <h2 class="section-title">
                        Report information.
                    </h2>

                    <p class="section-description">
                        Details recorded when this maintenance
                        request was submitted.
                    </p>

                    <div class="row g-3">

                        <div class="col-md-6">

                            <div class="detail-item">

                                <div class="detail-icon">
                                    <i class="bi bi-person"></i>
                                </div>

                                <div>

                                    <div class="detail-label">
                                        Submitted By
                                    </div>

                                    <div class="detail-value">

                                        {{ $maintenanceRequest->user->name ?? 'N/A' }}

                                    </div>

                                </div>

                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="detail-item">

                                <div class="detail-icon">
                                    <i class="bi bi-shop"></i>
                                </div>

                                <div>

                                    <div class="detail-label">
                                        Outlet
                                    </div>

                                    <div class="detail-value">

                                        {{ $maintenanceRequest->outlet->outlet_name ?? 'N/A' }}

                                    </div>

                                </div>

                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="detail-item">

                                <div class="detail-icon">
                                    <i class="bi bi-grid"></i>
                                </div>

                                <div>

                                    <div class="detail-label">
                                        Maintenance Category
                                    </div>

                                    <div class="detail-value">

                                        {{ $maintenanceRequest->category->category_name ?? 'N/A' }}

                                    </div>

                                </div>

                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="detail-item">

                                <div class="detail-icon">
                                    <i class="bi bi-exclamation-triangle"></i>
                                </div>

                                <div>

                                    <div class="detail-label">
                                        Priority Level
                                    </div>

                                    <span class="priority-badge {{ $maintenanceRequest->priority }}">

                                        {{ ucfirst($maintenanceRequest->priority) }}

                                    </span>

                                </div>

                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="detail-item">

                                <div class="detail-icon">
                                    <i class="bi bi-calendar-event"></i>
                                </div>

                                <div>

                                    <div class="detail-label">
                                        Date Submitted
                                    </div>

                                    <div class="detail-value">

                                        {{ $submittedDate }}

                                    </div>

                                </div>

                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="detail-item">

                                <div class="detail-icon">
                                    <i class="bi bi-hash"></i>
                                </div>

                                <div>

                                    <div class="detail-label">
                                        Report Reference
                                    </div>

                                    <div class="detail-value">

                                        #{{ $maintenanceRequest->id }}

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="description-box">

                        <h6>

                            <i class="bi bi-card-text me-2"></i>

                            Issue Description

                        </h6>

                        <p>{{ $maintenanceRequest->description }}</p>

                    </div>

                </section>

                <!-- UPDATE HISTORY -->

                <section class="report-panel">

                    <div class="section-eyebrow">
                        MAINTENANCE ACTIVITY
                    </div>

                    <h2 class="section-title">
                        Update history.
                    </h2>

                    <p class="section-description">

                        Review administrator remarks and recorded
                        status changes, starting with the latest update.

                    </p>

                    <div class="timeline">

                        @forelse($updates as $update)

                            <div class="timeline-item">

                                <div class="timeline-marker">

                                    <i class="bi bi-clock-history"></i>

                                </div>

                                <div class="timeline-content">

                                    <div class="timeline-date">

                                        <i class="bi bi-calendar3 me-1"></i>

                                        {{ $update->created_at?->format('d M Y, h:i A') ?? 'N/A' }}

                                    </div>

                                    <div class="status-transition">

                                        <span class="status-badge {{ $update->old_status }}">

                                            {{ ucwords(str_replace('_', ' ', $update->old_status ?? 'N/A')) }}

                                        </span>

                                        <i class="bi bi-arrow-right"></i>

                                        <span class="status-badge {{ $update->new_status }}">

                                            {{ ucwords(str_replace('_', ' ', $update->new_status)) }}

                                        </span>

                                    </div>

                                    <div class="updated-by">

                                        <i class="bi bi-person-check me-1"></i>

                                        Updated by:

                                        <strong>

                                            {{ $update->updatedBy->name ?? 'N/A' }}

                                        </strong>

                                    </div>

                                    <div class="remarks-box">

                                        <h6>Administrator Remarks</h6>

                                        <p>{{ $update->remarks ?: 'No additional remarks provided.' }}</p>

                                    </div>

                                </div>

                            </div>

                        @empty

                            <div class="empty-history">

                                <i class="bi bi-clock-history"></i>

                                <h6>No Updates Yet</h6>

                                <p>
                                    No maintenance updates have been
                                    recorded for this request.
                                </p>

                            </div>

                        @endforelse

                    </div>

                </section>

            </div>

            <!-- SUPPORTING INFORMATION -->

            <div class="col-xl-4">

                <section class="report-panel">

                    <div class="section-eyebrow">
                        SUPPORTING EVIDENCE
                    </div>

                    <h2 class="section-title">
                        Maintenance photo.
                    </h2>

                    <p class="section-description">
                        Supporting image attached to the original report.
                    </p>

                    @if($maintenanceRequest->image)

                        <img src="{{ asset('storage/' . $maintenanceRequest->image) }}"
                             alt="Maintenance report photo"
                             class="report-image">

                        <a href="{{ asset('storage/' . $maintenanceRequest->image) }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="btn-outline-navy w-100 mt-3">

                            <i class="bi bi-arrows-fullscreen"></i>

                            View Full Image

                        </a>

                    @else

                        <div class="empty-photo">

                            <i class="bi bi-image"></i>

                            <p>
                                No supporting photo was attached
                                to this report.
                            </p>

                        </div>

                    @endif

                </section>

                <!-- CURRENT STATUS INFORMATION -->

                <section class="notice-panel">

                    <i class="bi {{ $currentStatusIcon }}"></i>

                    @if($maintenanceRequest->status === 'pending')

                        <h5>Awaiting review.</h5>

                        <p>
                            Your maintenance report is pending
                            administrator review. Any recorded
                            updates will appear in the update history.
                        </p>

                    @elseif($maintenanceRequest->status === 'approved')

                        <h5>Request approved.</h5>

                        <p>
                            Your maintenance request has been approved.
                            Check the update history for further
                            instructions or progress notes.
                        </p>

                    @elseif($maintenanceRequest->status === 'in_progress')

                        <h5>Maintenance in progress.</h5>

                        <p>
                            Your reported issue is currently marked
                            as in progress. Follow the administrator's
                            remarks for further information.
                        </p>

                    @elseif($maintenanceRequest->status === 'resolved')

                        <h5>Maintenance resolved.</h5>

                        <p>
                            This maintenance request has been marked
                            as resolved. Review the update history
                            for information about its resolution.
                        </p>

                    @else

                        <h5>{{ $currentStatusLabel }}</h5>

                        <p>
                            Review the maintenance update history
                            for more information about this request.
                        </p>

                    @endif

                </section>

                <!-- QUICK ACTIONS -->

                <section class="report-panel">

                    <div class="section-eyebrow">
                        OUTLET OPERATIONS
                    </div>

                    <h5 class="fw-semibold mb-3">
                        Quick actions.
                    </h5>

                    <a href="{{ route('branch-manager.maintenance.index') }}"
                       class="btn-outline-navy w-100 mb-3">

                        <i class="bi bi-clipboard-list"></i>

                        All Maintenance Reports

                    </a>

                    <a href="{{ route('branch-manager.maintenance.create') }}"
                       class="btn-navy w-100 mb-3">

                        <i class="bi bi-plus-circle"></i>

                        Submit New Report

                    </a>

                    <a href="{{ route('branch-manager.dashboard') }}"
                       class="btn-outline-navy w-100">

                        <i class="bi bi-grid"></i>

                        Back to Dashboard

                    </a>

                </section>

            </div>

        </div>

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
