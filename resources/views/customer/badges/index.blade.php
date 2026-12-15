<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Badges | ZUS Coffee</title>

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

        /* ACHIEVEMENT BANNER */

        .achievement-banner {
            display: grid;
            grid-template-columns: 1.3fr 1fr;
            background: var(--navy);
            color: var(--cream);
            border-radius: 2px;
            overflow: hidden;
            margin-bottom: 30px;
        }

        .banner-content {
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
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

        .btn-cream {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: fit-content;
            background: var(--cream);
            color: var(--navy);
            border: 1px solid var(--cream);
            padding: 12px 18px;
            border-radius: 2px;
            font-size: 13px;
            text-decoration: none;
        }

        .btn-cream:hover {
            background: transparent;
            color: var(--cream);
        }

        .collection-panel {
            background: var(--dark-navy);
            padding: 35px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .collection-icon {
            font-size: 32px;
            color: #D5DDEB;
            margin-bottom: 18px;
        }

        .collection-label {
            color: #D5DDEB;
            font-size: 11px;
            letter-spacing: 1.5px;
        }

        .collection-value {
            color: var(--cream);
            font-size: clamp(38px, 5vw, 60px);
            font-weight: 600;
            letter-spacing: -2px;
            margin: 10px 0;
        }

        .collection-value span {
            font-size: 25px;
            color: #AABBD5;
            font-weight: 400;
        }

        .collection-progress {
            height: 8px;
            background: rgba(255,255,255,0.18);
            border-radius: 2px;
            margin-top: 15px;
            margin-bottom: 10px;
        }

        .collection-progress .progress-bar {
            background: var(--cream) !important;
        }

        .collection-caption {
            font-size: 12px;
            color: #D5DDEB;
        }

        /* SUMMARY CARDS */

        .achievement-stat {
            background: var(--white);
            border: 1px solid var(--border);
            padding: 22px;
            height: 100%;
            display: flex;
            align-items: center;
            gap: 16px;
            border-radius: 2px;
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
            flex-shrink: 0;
        }

        .stat-label {
            color: var(--muted);
            font-size: 11px;
            margin-bottom: 5px;
        }

        .stat-value {
            color: var(--navy);
            font-size: 27px;
            font-weight: 600;
            line-height: 1.2;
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
            line-height: 1.7;
            margin-bottom: 25px;
        }

        /* BADGE CARDS */

        .achievement-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 2px;
            padding: 28px 24px;
            height: 100%;
            display: flex;
            flex-direction: column;
            text-align: center;
            transition: border-color 0.2s ease;
        }

        .achievement-card:hover {
            border-color: var(--navy);
        }

        .achievement-card.earned {
            border-top: 4px solid var(--navy);
        }

        .achievement-card.locked {
            border-top: 4px solid #C8CDD3;
        }

        .achievement-number {
            font-size: 10px;
            letter-spacing: 1.5px;
            color: var(--muted);
            margin-bottom: 25px;
        }

        .medallion-outer {
            width: 130px;
            height: 130px;
            border: 1px solid #AABBD5;
            border-radius: 50%;
            padding: 8px;
            margin: 0 auto 24px;
            position: relative;
        }

        .medallion {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            background: var(--navy);
            color: var(--cream);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 47px;
            border: 3px solid #D5DDEB;
        }

        .locked .medallion-outer {
            border-color: #DADDDC;
        }

        .locked .medallion {
            background: #E9EBEE;
            color: #68717C;
            border-color: #DADDDC;
        }

        .medallion-status {
            position: absolute;
            right: 0;
            bottom: 0;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            border: 3px solid var(--white);
            background: #28734A;
            color: var(--white);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
        }

        .locked .medallion-status {
            background: #68717C;
        }

        .achievement-title {
            color: var(--navy);
            font-size: 22px;
            font-weight: 600;
            letter-spacing: -0.5px;
            margin-bottom: 12px;
            overflow-wrap: anywhere;
        }

        .achievement-description {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
            margin-bottom: 20px;
            overflow-wrap: anywhere;
        }

        .achievement-bottom {
            margin-top: auto;
        }

        .requirement-box {
            background: var(--soft-cream);
            padding: 15px;
            margin-bottom: 20px;
        }

        .requirement-label {
            font-size: 10px;
            letter-spacing: 1px;
            color: var(--muted);
            margin-bottom: 6px;
        }

        .requirement-value {
            color: var(--navy);
            font-size: 13px;
            font-weight: 600;
        }

        /* INDIVIDUAL PROGRESS */

        .progress-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            font-size: 12px;
            color: var(--muted);
            margin-bottom: 10px;
        }

        .badge-progress {
            height: 7px;
            background: var(--light-blue);
            border-radius: 2px;
            margin-bottom: 12px;
        }

        .badge-progress .progress-bar {
            background: var(--navy);
        }

        .earned .badge-progress .progress-bar {
            background: #28734A;
        }

        .progress-caption {
            font-size: 12px;
            color: var(--muted);
            line-height: 1.7;
            margin-bottom: 20px;
        }

        /* ACHIEVEMENT STATUS */

        .status-label {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 9px 16px;
            border-radius: 2px;
            font-size: 12px;
            font-weight: 500;
        }

        .status-earned {
            background: #E6F2E9;
            color: #28734A;
        }

        .status-locked {
            background: #E9EBEE;
            color: #68717C;
        }

        /* INFORMATION PANEL */

        .information-panel {
            background: var(--soft-cream);
            border: 1px solid var(--border);
            padding: 30px;
            margin-top: 35px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
        }

        .information-panel h5 {
            color: var(--navy);
            font-weight: 600;
            margin-bottom: 10px;
        }

        .information-panel p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
            max-width: 550px;
            margin-bottom: 0;
        }

        .btn-navy {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            background: var(--navy);
            color: var(--cream);
            border: 1px solid var(--navy);
            padding: 12px 18px;
            border-radius: 2px;
            font-size: 13px;
            text-decoration: none;
        }

        .btn-navy:hover {
            background: var(--dark-navy);
            color: var(--cream);
        }

        /* EMPTY STATE */

        .empty-state {
            background: var(--white);
            border: 1px solid var(--border);
            padding: 60px 25px;
            text-align: center;
        }

        .empty-state i {
            color: var(--navy);
            font-size: 45px;
        }

        .empty-state h5 {
            color: var(--navy);
            margin-top: 20px;
        }

        .empty-state p {
            color: var(--muted);
            font-size: 13px;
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

            .achievement-banner {
                grid-template-columns: 1fr;
            }

            .banner-content,
            .collection-panel {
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

            .banner-content,
            .collection-panel,
            .information-panel {
                padding: 25px;
            }

            .achievement-card {
                padding: 25px 20px;
            }

        }

    </style>

</head>

<body>

@php

    $totalBadges = $badges->count();

    $earnedCount = $badges->filter(
        fn($badge) => in_array($badge->id, $earnedBadgeIds)
    )->count();

    $lockedCount = max(0, $totalBadges - $earnedCount);

    $collectionPercentage = $totalBadges > 0
        ? round(($earnedCount / $totalBadges) * 100)
        : 0;

@endphp

<!-- SIDEBAR -->

<aside class="sidebar">

    <div class="sidebar-brand">

        <h2>ZUS COFFEE</h2>

        <p>CUSTOMER PORTAL</p>

    </div>

    <nav aria-label="Customer navigation">

        <div class="nav-category">OVERVIEW</div>

        <a href="{{ url('/customer/dashboard') }}">
            <i class="bi bi-grid"></i>
            Dashboard
        </a>

        <div class="nav-category">YOUR REWARDS</div>

        <a href="{{ route('customer.challenges.index') }}">
            <i class="bi bi-trophy"></i>
            Challenges
        </a>

        <a href="{{ route('customer.rewards.index') }}">
            <i class="bi bi-gift"></i>
            Rewards
        </a>

        <a href="{{ route('customer.rewards.history') }}">
            <i class="bi bi-clock-history"></i>
            Redemption History
        </a>

        <a href="{{ route('customer.badges.index') }}"
           class="active"
           aria-current="page">

            <i class="bi bi-award"></i>
            My Badges

        </a>

        <a href="{{ route('customer.leaderboard.index') }}">
            <i class="bi bi-bar-chart-line"></i>
            Leaderboard
        </a>

        <div class="nav-category">YOUR EXPERIENCE</div>

        <a href="{{ route('customer.signature.index') }}">
            <i class="bi bi-cup-hot"></i>
            Signature Creation
        </a>

        <a href="{{ route('customer.transactions.index') }}">
            <i class="bi bi-receipt"></i>
            Purchase History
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

                <h4>My Badges</h4>

                <p>Your ZUS Coffee rewards experience.</p>

            </div>

        </div>

        <div class="profile">

            <div class="profile-icon">

                <i class="bi bi-person"></i>

            </div>

            <div>

                <strong>{{ Auth::user()->name }}</strong>

                <div class="text-muted small">
                    Customer Account
                </div>

            </div>

        </div>

    </header>

    <div class="main-content">

        <!-- ACHIEVEMENT BANNER -->

        <section class="achievement-banner">

            <div class="banner-content">

                <div class="eyebrow">

                    EVERY ACHIEVEMENT MATTERS

                </div>

                <h1>Celebrate every milestone.</h1>

                <p>

                    Your coffee journey deserves recognition.
                    Complete challenges, unlock achievements
                    and build your personal ZUS Coffee badge collection.

                </p>

                <a href="{{ route('customer.challenges.index') }}"
                   class="btn-cream">

                    Explore Challenges

                    <i class="bi bi-arrow-right"></i>

                </a>

            </div>

            <div class="collection-panel">

                <div class="collection-icon">

                    <i class="bi bi-award"></i>

                </div>

                <div class="collection-label">

                    YOUR BADGE COLLECTION

                </div>

                <div class="collection-value">

                    {{ $earnedCount }}

                    <span>/ {{ $totalBadges }}</span>

                </div>

                <div class="collection-caption">

                    Badges earned

                </div>

                <div class="progress collection-progress"
                     role="progressbar"
                     aria-label="Badge collection progress"
                     aria-valuenow="{{ $collectionPercentage }}"
                     aria-valuemin="0"
                     aria-valuemax="100">

                    <div class="progress-bar"
                         style="width: {{ $collectionPercentage }}%">

                    </div>

                </div>

                <div class="collection-caption">

                    {{ $collectionPercentage }}% of collection completed

                </div>

            </div>

        </section>

        <!-- NOTIFICATIONS -->

        @if(session('success'))

            <div class="alert alert-success" role="alert">

                {{ session('success') }}

            </div>

        @endif

        @if(session('error'))

            <div class="alert alert-danger" role="alert">

                {{ session('error') }}

            </div>

        @endif

        <!-- ACHIEVEMENT SUMMARY -->

        <section class="row g-3 mb-5">

            <div class="col-md-4">

                <div class="achievement-stat">

                    <div class="stat-icon">

                        <i class="bi bi-award"></i>

                    </div>

                    <div>

                        <div class="stat-label">
                            Badges Earned
                        </div>

                        <div class="stat-value">
                            {{ $earnedCount }}
                        </div>

                    </div>

                </div>

            </div>

            <div class="col-md-4">

                <div class="achievement-stat">

                    <div class="stat-icon">

                        <i class="bi bi-lock"></i>

                    </div>

                    <div>

                        <div class="stat-label">
                            Badges Locked
                        </div>

                        <div class="stat-value">
                            {{ $lockedCount }}
                        </div>

                    </div>

                </div>

            </div>

            <div class="col-md-4">

                <div class="achievement-stat">

                    <div class="stat-icon">

                        <i class="bi bi-trophy"></i>

                    </div>

                    <div>

                        <div class="stat-label">
                            Completed Challenges
                        </div>

                        <div class="stat-value">
                            {{ $completedChallenges }}
                        </div>

                    </div>

                </div>

            </div>

        </section>

        <!-- BADGE COLLECTION -->

        <section>

            <div class="section-eyebrow">

                YOUR COFFEE ACHIEVEMENTS

            </div>

            <h2 class="section-title">

                Badge collection.

            </h2>

            <p class="section-description">

                Discover your achievements and track your progress
                towards unlocking the next badge.

            </p>

            <div class="row g-3">

                @forelse($badges as $badge)

                    @php

                        $isEarned = in_array(
                            $badge->id,
                            $earnedBadgeIds
                        );

                        $required = max(
                            0,
                            (int) $badge->required_challenges
                        );

                        $currentProgress = $isEarned
                            ? $required
                            : min(
                                $required,
                                max(0, $completedChallenges)
                            );

                        $remaining = max(
                            0,
                            $required - $completedChallenges
                        );

                        $percentage = $required > 0
                            ? round(($currentProgress / $required) * 100)
                            : 100;

                    @endphp

                    <div class="col-md-6 col-xxl-4">

                        <article class="achievement-card {{ $isEarned ? 'earned' : 'locked' }}">

                            <div class="achievement-number">

                                ACHIEVEMENT {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}

                            </div>

                            <!-- BADGE MEDALLION -->

                            <div class="medallion-outer">

                                <div class="medallion">

                                    <i class="bi {{ $badge->badge_icon ?? 'bi-award' }}"
                                       aria-hidden="true"></i>

                                </div>

                                <div class="medallion-status">

                                    <i class="bi {{ $isEarned ? 'bi-check-lg' : 'bi-lock-fill' }}"
                                       aria-hidden="true"></i>

                                </div>

                            </div>

                            <h3 class="achievement-title">

                                {{ $badge->badge_name }}

                            </h3>

                            <p class="achievement-description">

                                {{ $badge->description }}

                            </p>

                            <div class="achievement-bottom">

                                <!-- REQUIREMENT -->

                                <div class="requirement-box">

                                    <div class="requirement-label">

                                        UNLOCK REQUIREMENT

                                    </div>

                                    <div class="requirement-value">

                                        {{ $required }}

                                        completed {{ $required === 1 ? 'challenge' : 'challenges' }}

                                    </div>

                                </div>

                                <!-- PROGRESS -->

                                <div class="progress-info">

                                    <span>Your progress</span>

                                    <strong>
                                        {{ $percentage }}%
                                    </strong>

                                </div>

                                <div class="progress badge-progress"
                                     role="progressbar"
                                     aria-label="Badge achievement progress"
                                     aria-valuenow="{{ $percentage }}"
                                     aria-valuemin="0"
                                     aria-valuemax="100">

                                    <div class="progress-bar"
                                         style="width: {{ $percentage }}%">

                                    </div>

                                </div>

                                <div class="progress-caption">

                                    {{ $currentProgress }} / {{ $required }}

                                    challenges completed

                                </div>

                                <!-- STATUS -->

                                @if($isEarned)

                                    <span class="status-label status-earned">

                                        <i class="bi bi-check-circle"></i>

                                        Badge Earned

                                    </span>

                                    <p class="progress-caption mt-3 mb-0">

                                        Congratulations on unlocking this achievement!

                                    </p>

                                @else

                                    <span class="status-label status-locked">

                                        <i class="bi bi-lock"></i>

                                        Badge Locked

                                    </span>

                                    <p class="progress-caption mt-3 mb-0">

                                        @if($remaining > 0)

                                            Complete {{ $remaining }} more
                                            {{ $remaining === 1 ? 'challenge' : 'challenges' }}
                                            to unlock this badge.

                                        @else

                                            Requirement reached.
                                            Badge award pending.

                                        @endif

                                    </p>

                                @endif

                            </div>

                        </article>

                    </div>

                @empty

                    <div class="col-12">

                        <div class="empty-state">

                            <i class="bi bi-award"></i>

                            <h5>No Badges Available</h5>

                            <p>

                                Check back later for new achievements.

                            </p>

                        </div>

                    </div>

                @endforelse

            </div>

        </section>

        <!-- INFORMATION PANEL -->

        <section class="information-panel">

            <div>

                <div class="section-eyebrow">

                    KEEP MOVING FORWARD

                </div>

                <h5>Your next achievement awaits.</h5>

                <p>

                    Join available challenges and complete their
                    objectives to unlock more badges.
                    Every completed challenge brings you closer
                    to your next milestone.

                </p>

            </div>

            <a href="{{ route('customer.challenges.index') }}"
               class="btn-navy">

                View Challenges

                <i class="bi bi-arrow-right"></i>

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
