<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Leaderboard | ZUS Coffee</title>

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

        /* LEADERBOARD BANNER */

        .leaderboard-banner {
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

        .personal-rank {
            background: var(--dark-navy);
            padding: 35px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .personal-rank-icon {
            font-size: 35px;
            color: #D5DDEB;
            margin-bottom: 18px;
        }

        .personal-rank-label {
            color: #D5DDEB;
            font-size: 11px;
            letter-spacing: 1.5px;
        }

        .personal-rank-value {
            color: var(--cream);
            font-size: clamp(45px, 6vw, 70px);
            font-weight: 600;
            letter-spacing: -2px;
            margin: 10px 0;
        }

        .personal-rank-caption {
            color: #D5DDEB;
            font-size: 13px;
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

        /* PERSONAL PERFORMANCE */

        .performance-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 2px;
            padding: 22px;
            height: 100%;
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .performance-icon {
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

        .performance-label {
            color: var(--muted);
            font-size: 12px;
            margin-bottom: 5px;
        }

        .performance-value {
            color: var(--navy);
            font-size: 29px;
            font-weight: 600;
            line-height: 1.3;
            overflow-wrap: anywhere;
        }

        .performance-caption {
            color: var(--muted);
            font-size: 11px;
            margin-top: 5px;
        }

        /* TOP THREE CUSTOMERS */

        .podium-row {
            align-items: stretch;
        }

        .podium-card {
            --medal-color: #68717C;
            --medal-bg: #E9EBEE;

            background: var(--white);
            border: 1px solid var(--border);
            border-top: 4px solid var(--medal-color);
            border-radius: 2px;
            padding: 28px 20px;
            text-align: center;
            height: 100%;
            display: flex;
            flex-direction: column;
            position: relative;
        }

        .rank-1 {
            --medal-color: #B58A27;
            --medal-bg: #F5ECD3;
        }

        .rank-2 {
            --medal-color: #858F9C;
            --medal-bg: #E9EDF1;
        }

        .rank-3 {
            --medal-color: #A86B42;
            --medal-bg: #F3E5DB;
        }

        .podium-card.rank-1 {
            background: var(--navy);
            color: var(--cream);
            border-color: var(--navy);
            border-top-color: #D4AF37;
        }

        .medal-circle {
            width: 95px;
            height: 95px;
            background: var(--medal-bg);
            color: var(--medal-color);
            border: 2px solid var(--medal-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 43px;
            margin: 0 auto 18px;
        }

        .podium-position {
            color: var(--medal-color);
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 1.5px;
            margin-bottom: 22px;
        }

        .rank-1 .podium-position {
            color: #E5C76F;
        }

        .customer-avatar {
            width: 60px;
            height: 60px;
            background: var(--light-blue);
            color: var(--navy);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
            font-weight: 600;
            margin: 0 auto 15px;
        }

        .podium-name {
            color: var(--navy);
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 12px;
            overflow-wrap: anywhere;
        }

        .podium-points {
            color: var(--navy);
            font-size: 35px;
            font-weight: 600;
            letter-spacing: -1px;
            overflow-wrap: anywhere;
        }

        .podium-caption {
            color: var(--muted);
            font-size: 12px;
        }

        .podium-challenges {
            border-top: 1px solid var(--border);
            padding-top: 18px;
            margin-top: 20px;
            color: var(--muted);
            font-size: 12px;
        }

        .rank-1 .podium-name,
        .rank-1 .podium-points {
            color: var(--cream);
        }

        .rank-1 .podium-caption,
        .rank-1 .podium-challenges {
            color: #D5DDEB;
        }

        .rank-1 .podium-challenges {
            border-color: rgba(255,255,255,0.2);
        }

        .podium-bottom {
            margin-top: auto;
        }

        .you-label {
            display: inline-block;
            background: var(--light-blue);
            color: var(--navy);
            padding: 4px 9px;
            border-radius: 2px;
            font-size: 10px;
            font-weight: 600;
            vertical-align: middle;
        }

        .podium-you {
            margin-bottom: 12px;
        }

        /* OVERALL RANKINGS */

        .ranking-panel {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 2px;
            padding: 25px;
            margin-top: 35px;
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
            padding: 18px 16px;
            font-size: 13px;
            vertical-align: middle;
            border-bottom: 1px solid var(--border);
        }

        .table tbody tr:hover td {
            background: var(--cream);
        }

        .current-user td {
            background: var(--light-blue) !important;
            font-weight: 600;
        }

        .current-user td:first-child {
            border-left: 3px solid var(--navy);
        }

        .rank-number {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--navy);
            font-size: 16px;
            font-weight: 600;
            white-space: nowrap;
        }

        .rank-number.gold {
            color: #96701C;
        }

        .rank-number.silver {
            color: #68717C;
        }

        .rank-number.bronze {
            color: #A86B42;
        }

        .table-customer {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 160px;
        }

        .table-avatar {
            width: 38px;
            height: 38px;
            background: var(--soft-cream);
            color: var(--navy);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            font-weight: 600;
            flex-shrink: 0;
        }

        .customer-name {
            color: var(--navy);
            font-weight: 600;
        }

        .table-points {
            color: var(--navy);
            font-weight: 600;
            white-space: nowrap;
        }

        /* INFORMATION PANEL */

        .information-panel {
            background: var(--soft-cream);
            border: 1px solid var(--border);
            padding: 30px;
            margin-top: 30px;
        }

        .information-panel h5 {
            color: var(--navy);
            font-weight: 600;
            margin-bottom: 12px;
        }

        .information-panel p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
            margin-bottom: 0;
        }

        .rule-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-top: 20px;
        }

        .rule-icon {
            width: 40px;
            height: 40px;
            background: var(--white);
            color: var(--navy);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
            flex-shrink: 0;
        }

        .rule-item h6 {
            font-size: 13px;
            color: var(--navy);
            margin-bottom: 5px;
        }

        .btn-navy {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            background: var(--navy);
            color: var(--cream);
            border: 1px solid var(--navy);
            border-radius: 2px;
            padding: 12px 18px;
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
            padding: 45px 20px;
            text-align: center;
        }

        .empty-state i {
            color: var(--navy);
            font-size: 40px;
        }

        .empty-state h5 {
            color: var(--navy);
            margin-top: 15px;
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

            .leaderboard-banner {
                grid-template-columns: 1fr;
            }

            .banner-content,
            .personal-rank {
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
            .personal-rank,
            .information-panel {
                padding: 25px;
            }

            .ranking-panel {
                padding: 15px;
            }

        }

    </style>

</head>

<body>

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

        <a href="{{ route('customer.badges.index') }}">
            <i class="bi bi-award"></i>
            My Badges
        </a>

        <a href="{{ route('customer.leaderboard.index') }}"
           class="active"
           aria-current="page">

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

                <h4>Leaderboard</h4>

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

        <!-- LEADERBOARD BANNER -->

        <section class="leaderboard-banner">

            <div class="banner-content">

                <div class="eyebrow">

                    EVERY POINT TAKES YOU HIGHER

                </div>

                <h1>Rise to the challenge.</h1>

                <p>

                    Every purchase and completed challenge
                    brings you one step closer to the top.
                    Discover your ranking and celebrate the
                    achievements of the ZUS Coffee community.

                </p>

                <a href="{{ route('customer.challenges.index') }}"
                   class="btn-cream">

                    Explore Challenges

                    <i class="bi bi-arrow-right"></i>

                </a>

            </div>

            <div class="personal-rank">

                <div class="personal-rank-icon">

                    <i class="bi bi-trophy"></i>

                </div>

                <div class="personal-rank-label">

                    YOUR CURRENT RANKING

                </div>

                <div class="personal-rank-value">

                    {{ isset($currentCustomer->rank)
                        ? '#' . $currentCustomer->rank
                        : '—' }}

                </div>

                <div class="personal-rank-caption">

                    Out of {{ number_format($leaderboard->count()) }}
                    ranked customers

                </div>

            </div>

        </section>

        <!-- PERSONAL PERFORMANCE -->

        <section class="mb-5">

            <div class="section-eyebrow">

                YOUR PERSONAL MILESTONES

            </div>

            <h2 class="section-title">

                Your performance.

            </h2>

            <p class="section-description">

                Track your achievements and lifetime loyalty points.

            </p>

            <div class="row g-3">

                <div class="col-md-4">

                    <div class="performance-card">

                        <div class="performance-icon">

                            <i class="bi bi-trophy"></i>

                        </div>

                        <div>

                            <div class="performance-label">

                                Your Ranking

                            </div>

                            <div class="performance-value">

                                {{ isset($currentCustomer->rank)
                                    ? '#' . $currentCustomer->rank
                                    : '—' }}

                            </div>

                            <div class="performance-caption">

                                Current leaderboard position

                            </div>

                        </div>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="performance-card">

                        <div class="performance-icon">

                            <i class="bi bi-star"></i>

                        </div>

                        <div>

                            <div class="performance-label">

                                Lifetime Points

                            </div>

                            <div class="performance-value">

                                {{ number_format($currentCustomer->total_points ?? 0) }}

                            </div>

                            <div class="performance-caption">

                                Total points earned

                            </div>

                        </div>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="performance-card">

                        <div class="performance-icon">

                            <i class="bi bi-check-circle"></i>

                        </div>

                        <div>

                            <div class="performance-label">

                                Completed Challenges

                            </div>

                            <div class="performance-value">

                                {{ $currentCustomer->completed_challenges ?? 0 }}

                            </div>

                            <div class="performance-caption">

                                Challenges successfully completed

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </section>

        <!-- TOP THREE CUSTOMERS -->

        <section>

            <div class="section-eyebrow">

                THE COFFEE CHAMPIONS

            </div>

            <h2 class="section-title">

                Hall of fame.

            </h2>

            <p class="section-description">

                Celebrating our highest-ranked customers
                and their coffee achievements.

            </p>

            <div class="row g-3 podium-row">

                @forelse($topThree as $customer)

                    @php

                        $isCurrentUser =
                            (string) $customer->id === (string) auth()->id();

                        $position = match((int) $customer->rank) {
                            1 => 'FIRST PLACE',
                            2 => 'SECOND PLACE',
                            3 => 'THIRD PLACE',
                            default => 'RANK ' . $customer->rank,
                        };

                        $desktopOrder = match((int) $customer->rank) {
                            1 => 'order-md-2',
                            2 => 'order-md-1',
                            3 => 'order-md-3',
                            default => 'order-md-4',
                        };

                    @endphp

                    <div class="col-md-4 {{ $topThree->count() === 3 ? $desktopOrder : '' }}">

                        <article class="podium-card rank-{{ $customer->rank }}">

                            <div class="medal-circle">

                                <i class="bi {{ (int) $customer->rank === 1 ? 'bi-trophy-fill' : 'bi-award-fill' }}"></i>

                            </div>

                            <div class="podium-position">

                                {{ $position }}

                            </div>

                            <div class="customer-avatar">

                                {{ strtoupper(substr($customer->name, 0, 1)) }}

                            </div>

                            <h3 class="podium-name">

                                {{ $customer->name }}

                            </h3>

                            @if($isCurrentUser)

                                <div class="podium-you">

                                    <span class="you-label">

                                        YOU

                                    </span>

                                </div>

                            @endif

                            <div class="podium-bottom">

                                <div class="podium-points">

                                    {{ number_format($customer->total_points) }}

                                </div>

                                <div class="podium-caption">

                                    Lifetime Points

                                </div>

                                <div class="podium-challenges">

                                    <i class="bi bi-check-circle me-1"></i>

                                    {{ $customer->completed_challenges }}

                                    Completed Challenges

                                </div>

                            </div>

                        </article>

                    </div>

                @empty

                    <div class="col-12">

                        <div class="empty-state">

                            <i class="bi bi-trophy"></i>

                            <h5>No Ranked Customers Yet</h5>

                            <p>

                                Customer rankings will appear here
                                when ranking records are available.

                            </p>

                        </div>

                    </div>

                @endforelse

            </div>

        </section>

        <!-- OVERALL RANKINGS -->

        <section class="ranking-panel">

            <div class="section-eyebrow">

                THE ZUS COFFEE COMMUNITY

            </div>

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                <h2 class="section-title">

                    Overall rankings.

                </h2>

                <small class="text-muted">

                    {{ number_format($leaderboard->count()) }} customers

                </small>

            </div>

            <p class="section-description">

                See how your achievements compare with
                other customers in the community.

            </p>

            <div class="table-responsive">

                <table class="table align-middle">

                    <thead>

                        <tr>

                            <th scope="col">Rank</th>

                            <th scope="col">Customer</th>

                            <th scope="col">Completed Challenges</th>

                            <th scope="col">Lifetime Points</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($leaderboard as $customer)

                            @php

                                $isCurrentUser =
                                    (string) $customer->id === (string) auth()->id();

                                $rankClass = match((int) $customer->rank) {
                                    1 => 'gold',
                                    2 => 'silver',
                                    3 => 'bronze',
                                    default => '',
                                };

                            @endphp

                            <tr class="{{ $isCurrentUser ? 'current-user' : '' }}">

                                <td>

                                    <span class="rank-number {{ $rankClass }}">

                                        @if((int) $customer->rank <= 3)

                                            <i class="bi bi-award-fill"></i>

                                        @endif

                                        #{{ $customer->rank }}

                                    </span>

                                </td>

                                <td>

                                    <div class="table-customer">

                                        <div class="table-avatar">

                                            {{ strtoupper(substr($customer->name, 0, 1)) }}

                                        </div>

                                        <div>

                                            <span class="customer-name">

                                                {{ $customer->name }}

                                            </span>

                                            @if($isCurrentUser)

                                                <span class="you-label ms-2">

                                                    YOU

                                                </span>

                                            @endif

                                        </div>

                                    </div>

                                </td>

                                <td>

                                    {{ $customer->completed_challenges }}

                                </td>

                                <td>

                                    <span class="table-points">

                                        {{ number_format($customer->total_points) }}

                                        pts

                                    </span>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="4" class="text-center py-5">

                                    <i class="bi bi-bar-chart-line fs-1"></i>

                                    <h6 class="mt-3">

                                        No Ranking Records Available

                                    </h6>

                                    <p class="text-muted mb-0">

                                        Check back later for updated rankings.

                                    </p>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </section>

        <!-- RANKING INFORMATION -->

        <section class="information-panel">

            <div class="section-eyebrow">

                UNDERSTANDING YOUR RANK

            </div>

            <h5>How does the leaderboard work?</h5>

            <p>

                Your leaderboard position reflects your
                achievements throughout your coffee journey.

            </p>

            <div class="row g-3">

                <div class="col-md-4">

                    <div class="rule-item">

                        <div class="rule-icon">

                            <i class="bi bi-star"></i>

                        </div>

                        <div>

                            <h6>Lifetime Points</h6>

                            <p>

                                Rankings are based on points
                                earned through purchases and
                                completed challenges.

                            </p>

                        </div>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="rule-item">

                        <div class="rule-icon">

                            <i class="bi bi-gift"></i>

                        </div>

                        <div>

                            <h6>Redeem Without Losing Rank Points</h6>

                            <p>

                                Redeeming rewards does not
                                reduce your lifetime
                                leaderboard points.

                            </p>

                        </div>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="rule-item">

                        <div class="rule-icon">

                            <i class="bi bi-trophy"></i>

                        </div>

                        <div>

                            <h6>Challenge Achievements</h6>

                            <p>

                                When customers have equal points,
                                completed challenges are used
                                to determine their ranking.

                            </p>

                        </div>

                    </div>

                </div>

            </div>

            <a href="{{ route('customer.challenges.index') }}"
               class="btn-navy mt-4">

                Explore Challenges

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
