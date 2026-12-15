<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Customer Dashboard | ZUS Coffee</title>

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
            --soft-cream: #F0EFE9;
            --muted: #68717C;
            --border: #DADDDC;
            --light-blue: #E9EEF5;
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
            -webkit-font-smoothing: antialiased;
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
            color: var(--cream);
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
            transition: background 0.2s ease;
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
            transition: all 0.2s ease;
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

        .customer-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
            padding: 18px 30px;
            background: var(--cream);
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

        .customer-profile {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .profile-icon {
            width: 43px;
            height: 43px;
            border-radius: 50%;
            background: var(--light-blue);
            color: var(--navy);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .profile-name {
            font-size: 14px;
            font-weight: 600;
        }

        .profile-label {
            font-size: 11px;
            color: var(--muted);
        }

        .dashboard-content {
            padding: 30px;
        }

        /* WELCOME BANNER */

        .welcome-banner {
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
            background: var(--navy);
            color: var(--cream);
            overflow: hidden;
            margin-bottom: 30px;
            border-radius: 2px;
        }

        .welcome-content {
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .welcome-eyebrow {
            color: #D5DDEB;
            font-size: 10px;
            letter-spacing: 2px;
            margin-bottom: 18px;
        }

        .welcome-content h1 {
            color: var(--cream);
            font-size: clamp(28px, 3vw, 42px);
            font-weight: 600;
            line-height: 1.2;
            letter-spacing: -1.2px;
            margin-bottom: 15px;
            overflow-wrap: anywhere;
        }

        .welcome-content p {
            color: #D5DDEB;
            font-size: 14px;
            line-height: 1.8;
            margin-bottom: 25px;
        }

        .welcome-image {
            min-height: 330px;
            background-color: var(--dark-navy);
            background-image: url("{{ asset('images/zus-hero.jpg') }}");
            background-size: cover;
            background-position: center;
        }

        .btn-cream {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            background: var(--cream);
            color: var(--navy);
            border: 1px solid var(--cream);
            border-radius: 2px;
            padding: 12px 20px;
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
            width: fit-content;
            transition: all 0.2s ease;
        }

        .btn-cream:hover {
            background: transparent;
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
            font-size: 23px;
            font-weight: 600;
            letter-spacing: -0.5px;
            margin-bottom: 20px;
        }

        .section-description {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.7;
            margin-top: -12px;
            margin-bottom: 22px;
        }

        /* LOYALTY POINTS */

        .points-card {
            background: var(--navy);
            color: var(--cream);
            padding: 28px;
            border-radius: 2px;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .points-label {
            color: #D5DDEB;
            font-size: 11px;
            letter-spacing: 1.2px;
        }

        .points-value {
            color: var(--cream);
            font-size: clamp(35px, 4vw, 48px);
            font-weight: 600;
            letter-spacing: -1.5px;
            line-height: 1.2;
            margin: 18px 0 8px;
            overflow-wrap: anywhere;
        }

        .points-unit {
            font-size: 13px;
            color: #D5DDEB;
        }

        .points-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            color: var(--cream);
            font-size: 12px;
            text-decoration: none;
            border-top: 1px solid rgba(255,255,255,0.25);
            padding-top: 18px;
            margin-top: 22px;
        }

        .points-link:hover {
            color: #D5DDEB;
        }

        /* STATISTICS */

        .stat-card {
            background: var(--white);
            border: 1px solid var(--border) !important;
            border-radius: 2px !important;
            padding: 24px;
            height: 100%;
            box-shadow: none !important;
            display: flex;
            flex-direction: column;
        }

        .stat-icon {
            width: 43px;
            height: 43px;
            background: var(--light-blue);
            color: var(--navy);
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 2px;
            font-size: 21px;
            margin-bottom: 20px;
        }

        .stat-card h3 {
            color: var(--navy);
            font-size: 32px;
            font-weight: 600;
            letter-spacing: -0.8px;
            margin-bottom: 8px;
        }

        .stat-card p {
            color: var(--muted);
            font-size: 12px;
            margin-bottom: 20px;
        }

        .stat-link {
            color: var(--navy);
            font-size: 12px;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            border-top: 1px solid var(--border);
            padding-top: 16px;
            margin-top: auto;
        }

        .stat-link:hover {
            text-decoration: underline;
        }

        /* FEATURE CARDS */

        .experience-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 2px;
            padding: 25px;
            height: 100%;
            display: flex;
            flex-direction: column;
            transition: border-color 0.2s ease;
        }

        .experience-card:hover {
            border-color: var(--navy);
        }

        .experience-icon {
            width: 52px;
            height: 52px;
            background: var(--light-blue);
            color: var(--navy);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
            border-radius: 2px;
            margin-bottom: 24px;
        }

        .experience-card h5 {
            color: var(--navy);
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 12px;
        }

        .experience-card p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.7;
            margin-bottom: 25px;
        }

        .experience-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            color: var(--navy);
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            border-top: 1px solid var(--border);
            padding-top: 18px;
            margin-top: auto;
        }

        .experience-link:hover {
            color: var(--dark-navy);
            text-decoration: underline;
        }

        /* SIGNATURE CREATION */

        .signature-banner {
            background: var(--soft-cream);
            border: 1px solid var(--border);
            padding: 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 25px;
            margin: 30px 0;
        }

        .signature-banner h3 {
            color: var(--navy);
            font-size: 26px;
            font-weight: 600;
            letter-spacing: -0.6px;
            margin-bottom: 10px;
        }

        .signature-banner p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.7;
            margin-bottom: 0;
        }

        .btn-navy {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            background: var(--navy);
            color: var(--cream);
            border: 1px solid var(--navy);
            border-radius: 2px;
            padding: 13px 20px;
            font-size: 13px;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .btn-navy:hover {
            background: var(--dark-navy);
            color: var(--cream);
        }

        /* RECENT ACTIVITY */

        .activity-panel {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 2px;
            padding: 28px;
        }

        .activity-item {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 20px 0;
            border-bottom: 1px solid var(--border);
        }

        .activity-item:last-child {
            border-bottom: none;
        }

        .activity-icon {
            width: 45px;
            height: 45px;
            background: var(--light-blue);
            color: var(--navy);
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 2px;
            font-size: 20px;
            flex-shrink: 0;
        }

        .activity-info {
            flex: 1;
            min-width: 0;
            overflow-wrap: anywhere;
        }

        .activity-info h6 {
            color: var(--navy);
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 6px;
        }

        .activity-info small {
            color: var(--muted);
            font-size: 11px;
        }

        .activity-points {
            font-size: 14px;
            font-weight: 600;
            white-space: nowrap;
        }

        .empty-state {
            text-align: center;
            padding: 40px 15px;
            color: var(--muted);
        }

        .empty-state i {
            font-size: 35px;
            color: var(--navy);
        }

        .empty-state h6 {
            color: var(--navy);
            margin-top: 18px;
        }

        .empty-state p {
            font-size: 13px;
            margin-bottom: 0;
        }

        /* FOOTER */

        .dashboard-footer {
            border-top: 1px solid var(--border);
            text-align: center;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.9;
            padding: 25px 15px;
            margin-top: 40px;
        }

        /* RESPONSIVE DESIGN */

        @media (max-width: 1199px) {

            .welcome-content {
                padding: 30px;
            }

            .dashboard-content {
                padding: 25px;
            }

        }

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

            .welcome-image {
                min-height: 240px;
            }

            .welcome-content {
                padding: 30px;
            }

        }

        @media (max-width: 576px) {

            .customer-header {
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

            .welcome-content {
                padding: 25px;
            }

            .welcome-image {
                min-height: 200px;
            }

            .stat-card,
            .experience-card,
            .activity-panel {
                padding: 20px;
            }

            .signature-banner {
                padding: 25px;
            }

            .activity-item {
                gap: 10px;
                flex-wrap: wrap;
            }

            .activity-points {
                margin-left: auto;
            }

        }

    </style>

</head>

<body>

@php

    $customerStats = [
        [
            'label' => 'Completed Challenges',
            'value' => $completedChallenges,
            'icon' => 'bi-trophy',
            'route' => 'customer.challenges.index',
            'link' => 'View challenges',
        ],
        [
            'label' => 'Badges Earned',
            'value' => $badgesEarned,
            'icon' => 'bi-award',
            'route' => 'customer.badges.index',
            'link' => 'View badges',
        ],
        [
            'label' => 'Rewards Redeemed',
            'value' => $rewardsRedeemed,
            'icon' => 'bi-gift',
            'route' => 'customer.rewards.index',
            'link' => 'View rewards',
        ],
    ];

    $features = [
        [
            'title' => 'Challenges',
            'description' => 'Complete activities, achieve your goals and earn more loyalty points.',
            'icon' => 'bi-trophy',
            'route' => 'customer.challenges.index',
        ],
        [
            'title' => 'Rewards',
            'description' => 'Discover available rewards and redeem your accumulated points.',
            'icon' => 'bi-gift',
            'route' => 'customer.rewards.index',
        ],
        [
            'title' => 'My Badges',
            'description' => 'Celebrate your achievements and discover the badges you have earned.',
            'icon' => 'bi-award',
            'route' => 'customer.badges.index',
        ],
        [
            'title' => 'Leaderboard',
            'description' => 'Explore customer rankings and see how your lifetime points compare.',
            'icon' => 'bi-bar-chart-line',
            'route' => 'customer.leaderboard.index',
        ],
        [
            'title' => 'My Signature Creation',
            'description' => 'Discover your creativity and personalise your own signature coffee.',
            'icon' => 'bi-cup-hot',
            'route' => 'customer.signature.index',
        ],
        [
            'title' => 'Purchase History',
            'description' => 'Keep track of previous purchases and the points earned from each transaction.',
            'icon' => 'bi-receipt',
            'route' => 'customer.transactions.index',
        ],
    ];

@endphp

<!-- SIDEBAR -->

<aside class="sidebar">

    <div class="sidebar-brand">

        <h2>ZUS COFFEE</h2>

        <p>CUSTOMER PORTAL</p>

    </div>

    <nav aria-label="Customer navigation">

        <div class="nav-category">
            OVERVIEW
        </div>

        <a href="{{ url('/customer/dashboard') }}"
           class="active"
           aria-current="page">

            <i class="bi bi-grid"></i>
            Dashboard

        </a>

        <div class="nav-category">
            YOUR REWARDS
        </div>

        <a href="{{ route('customer.challenges.index') }}">

            <i class="bi bi-trophy"></i>
            Challenges

        </a>

        <a href="{{ route('customer.rewards.index') }}">

            <i class="bi bi-gift"></i>
            Rewards

        </a>

        <a href="{{ route('customer.badges.index') }}">

            <i class="bi bi-award"></i>
            My Badges

        </a>

        <a href="{{ route('customer.leaderboard.index') }}">

            <i class="bi bi-bar-chart-line"></i>
            Leaderboard

        </a>

        <div class="nav-category">
            YOUR EXPERIENCE
        </div>

        <a href="{{ route('customer.signature.index') }}">

            <i class="bi bi-cup-hot"></i>
            Signature Creation

        </a>

        <a href="{{ route('customer.transactions.index') }}">

            <i class="bi bi-receipt"></i>
            Purchase History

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

        <form method="POST" action="{{ route('logout') }}">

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

    <!-- HEADER -->

    <header class="customer-header">

        <div class="header-brand">

            <img src="{{ asset('images/zus-logo.png') }}"
                 alt="ZUS Coffee Logo"
                 class="header-logo">

            <div>

                <h4>Customer Dashboard</h4>

                <p>Your ZUS Coffee rewards experience.</p>

            </div>

        </div>

        <div class="customer-profile">

            <div class="profile-icon">

                <i class="bi bi-person"></i>

            </div>

            <div>

                <div class="profile-name">

                    {{ Auth::user()->name }}

                </div>

                <div class="profile-label">

                    Customer Account

                </div>

            </div>

        </div>

    </header>

    <div class="dashboard-content">

        <!-- WELCOME BANNER -->

        <section class="welcome-banner">

            <div class="welcome-content">

                <div class="welcome-eyebrow">

                    YOUR COFFEE. YOUR REWARDS.

                </div>

                <h1>

                    Welcome back,<br>
                    {{ Auth::user()->name }}.

                </h1>

                <p>

                    Make every coffee count. Complete challenges,
                    earn loyalty points and discover more ways
                    to enjoy your ZUS Coffee experience.

                </p>

                <a href="{{ route('customer.challenges.index') }}"
                   class="btn-cream">

                    Explore Challenges

                    <i class="bi bi-arrow-right"></i>

                </a>

            </div>

            <div class="welcome-image"
                 role="img"
                 aria-label="ZUS Coffee promotional banner">

            </div>

        </section>

        <!-- CUSTOMER OVERVIEW -->

        <section class="mb-5">

            <div class="section-eyebrow">

                YOUR LOYALTY JOURNEY

            </div>

            <h2 class="section-title">

                Your overview

            </h2>

            <div class="row g-3">

                <!-- AVAILABLE POINTS -->

                <div class="col-sm-6 col-xl-3">

                    <div class="points-card">

                        <div>

                            <div class="d-flex justify-content-between align-items-center">

                                <div class="points-label">

                                    AVAILABLE POINTS

                                </div>

                                <i class="bi bi-star fs-5"></i>

                            </div>

                            <div class="points-value">

                                {{ number_format($totalPoints) }}

                            </div>

                            <div class="points-unit">

                                Loyalty points

                            </div>

                        </div>

                        <a href="{{ route('customer.rewards.index') }}"
                           class="points-link">

                            Redeem Rewards

                            <i class="bi bi-arrow-right"></i>

                        </a>

                    </div>

                </div>

                <!-- OTHER STATISTICS -->

                @foreach($customerStats as $stat)

                    <div class="col-sm-6 col-xl-3">

                        <div class="stat-card">

                            <div class="stat-icon">

                                <i class="bi {{ $stat['icon'] }}"></i>

                            </div>

                            <h3>{{ number_format($stat['value']) }}</h3>

                            <p>{{ $stat['label'] }}</p>

                            <a href="{{ route($stat['route']) }}"
                               class="stat-link">

                                {{ $stat['link'] }}

                                <i class="bi bi-arrow-right"></i>

                            </a>

                        </div>

                    </div>

                @endforeach

            </div>

        </section>

        <!-- GAMIFICATION FEATURES -->

        <section class="mb-4">

            <div class="section-eyebrow">

                DISCOVER MORE

            </div>

            <h2 class="section-title">

                Explore your ZUS experience.

            </h2>

            <p class="section-description">

                Every purchase brings you closer to new
                achievements and exciting rewards.

            </p>

            <div class="row g-3">

                @foreach($features as $feature)

                    <div class="col-md-6 col-xl-4">

                        <article class="experience-card">

                            <div class="experience-icon">

                                <i class="bi {{ $feature['icon'] }}"></i>

                            </div>

                            <h5>{{ $feature['title'] }}</h5>

                            <p>{{ $feature['description'] }}</p>

                            <a href="{{ route($feature['route']) }}"
                               class="experience-link">

                                Explore

                                <i class="bi bi-arrow-up-right"></i>

                            </a>

                        </article>

                    </div>

                @endforeach

            </div>

        </section>

        <!-- SIGNATURE CREATION BANNER -->

        <section class="signature-banner">

            <div>

                <div class="section-eyebrow">

                    MADE BY YOU

                </div>

                <h3>Your coffee, your signature.</h3>

                <p>

                    Complete challenges to unlock your
                    personalised signature coffee experience.

                </p>

            </div>

            <a href="{{ route('customer.signature.index') }}"
               class="btn-navy">

                My Signature Creation

                <i class="bi bi-arrow-right"></i>

            </a>

        </section>

        <!-- RECENT ACTIVITY -->

        <section class="activity-panel">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">

                <div>

                    <div class="section-eyebrow">

                        YOUR POINTS HISTORY

                    </div>

                    <h2 class="section-title mb-0">

                        Recent activity

                    </h2>

                </div>

                <a href="{{ route('customer.transactions.index') }}"
                   class="btn-navy">

                    Purchase History

                    <i class="bi bi-arrow-right"></i>

                </a>

            </div>

            @forelse(($recentActivities ?? collect()) as $activity)

                <div class="activity-item">

                    <div class="activity-icon">

                        <i class="bi {{ $activity->points < 0 ? 'bi-gift' : 'bi-star' }}"></i>

                    </div>

                    <div class="activity-info">

                        <h6>

                            {{ $activity->description ?: ucfirst($activity->type) }}

                        </h6>

                        <small>

                            {{ $activity->transaction_date?->format('d M Y, h:i A') }}

                        </small>

                    </div>

                    <strong class="activity-points {{ $activity->points < 0 ? 'text-danger' : 'text-success' }}">

                        {{ $activity->points > 0 ? '+' : '' }}{{ number_format($activity->points) }} pts

                    </strong>

                </div>

            @empty

                <div class="empty-state">

                    <i class="bi bi-clock-history"></i>

                    <h6>No Recent Activity</h6>

                    <p>

                        Your points and reward activities
                        will appear here.

                    </p>

                </div>

            @endforelse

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

</body>
</html>
