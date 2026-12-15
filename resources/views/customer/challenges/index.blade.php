<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Challenges | ZUS Coffee</title>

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
        }

        .main-content {
            padding: 30px;
        }

        /* CHALLENGE BANNER */

        .challenge-banner {
            background: var(--navy);
            color: var(--cream);
            display: grid;
            grid-template-columns: 1fr 180px;
            align-items: center;
            gap: 25px;
            padding: 40px;
            margin-bottom: 30px;
            border-radius: 2px;
        }

        .eyebrow {
            font-size: 10px;
            letter-spacing: 2px;
            margin-bottom: 15px;
        }

        .challenge-banner .eyebrow {
            color: #D5DDEB;
        }

        .challenge-banner h1 {
            color: var(--cream);
            font-size: clamp(28px, 4vw, 42px);
            font-weight: 600;
            letter-spacing: -1px;
            margin-bottom: 15px;
        }

        .challenge-banner p {
            color: #D5DDEB;
            font-size: 14px;
            line-height: 1.8;
            margin-bottom: 0;
            max-width: 550px;
        }

        .banner-icon {
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 100px;
            color: #D5DDEB;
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

        /* CHALLENGE CARDS */

        .challenge-card {
            background: var(--white);
            border: 1px solid var(--border) !important;
            border-radius: 2px !important;
            padding: 25px;
            height: 100%;
            display: flex;
            flex-direction: column;
            box-shadow: none !important;
            transition: border-color 0.2s ease;
        }

        .challenge-card:hover {
            border-color: var(--navy) !important;
        }

        .challenge-icon {
            width: 55px;
            height: 55px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--light-blue);
            color: var(--navy);
            font-size: 26px;
            border-radius: 2px;
        }

        .challenge-type {
            color: var(--muted);
            font-size: 10px;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-top: 22px;
            margin-bottom: 10px;
        }

        .challenge-title {
            color: var(--navy);
            font-size: 21px;
            font-weight: 600;
            letter-spacing: -0.4px;
            margin-bottom: 12px;
            overflow-wrap: anywhere;
        }

        .challenge-description {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
            margin-bottom: 20px;
            overflow-wrap: anywhere;
        }

        .points-reward {
            background: var(--navy);
            color: var(--cream);
            font-size: 12px;
            padding: 8px 12px;
            border-radius: 2px;
            white-space: nowrap;
        }

        .target-info {
            background: var(--soft-cream);
            padding: 13px;
            color: var(--navy);
            font-size: 12px;
            margin-bottom: 20px;
        }

        .challenge-bottom {
            margin-top: auto;
        }

        /* CHALLENGE STATUS */

        .status-label {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 10px;
            font-size: 11px;
            font-weight: 500;
            border-radius: 2px;
        }

        .status-available {
            background: #E9EEF5;
            color: #00205B;
        }

        .status-progress {
            background: #FFF3D6;
            color: #926300;
        }

        .status-completed {
            background: #E6F2E9;
            color: #28734A;
        }

        .status-other {
            background: #F0EFE9;
            color: #68717C;
        }

        /* PROGRESS BAR */

        .progress-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            font-size: 12px;
            color: var(--muted);
            margin: 18px 0 10px;
        }

        .progress-percentage {
            color: var(--navy);
            font-weight: 600;
        }

        .progress {
            height: 8px;
            background: var(--light-blue);
            border-radius: 2px;
            margin-bottom: 10px;
        }

        .progress-bar {
            background: var(--navy);
        }

        .progress-bar.completed {
            background: #28734A;
        }

        .completion-message {
            color: #28734A;
            font-size: 12px;
            margin-top: 15px;
            line-height: 1.6;
        }

        /* BUTTONS */

        .btn-join {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            background: var(--navy);
            color: var(--cream);
            border: 1px solid var(--navy);
            padding: 13px 18px;
            font-size: 13px;
            font-weight: 500;
            border-radius: 2px;
            margin-top: 18px;
        }

        .btn-join:hover {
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
            margin-top: 20px;
            color: var(--navy);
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

        /* RESPONSIVE */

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

            .challenge-banner {
                grid-template-columns: 1fr;
                padding: 25px;
            }

            .banner-icon {
                display: none;
            }

            .challenge-card {
                padding: 20px;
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

        <a href="{{ route('customer.challenges.index') }}"
           class="active"
           aria-current="page">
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

                <h4>Challenges</h4>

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

        <!-- BANNER -->

        <section class="challenge-banner">

            <div>

                <div class="eyebrow">
                    EVERY CUP COUNTS
                </div>

                <h1>Challenge yourself.</h1>

                <p>

                    Make your coffee journey more rewarding.
                    Complete challenges, collect loyalty points
                    and unlock exciting achievements along the way.

                </p>

            </div>

            <div class="banner-icon" aria-hidden="true">

                <i class="bi bi-trophy"></i>

            </div>

        </section>

        <!-- NOTIFICATIONS -->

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

                @foreach($errors->all() as $error)

                    <div>{{ $error }}</div>

                @endforeach

            </div>

        @endif

        <!-- CHALLENGES -->

        <section>

            <div class="section-eyebrow">
                YOUR NEXT ACHIEVEMENT
            </div>

            <h2 class="section-title">
                Explore challenges
            </h2>

            <p class="section-description">

                Join available challenges and keep track
                of your progress towards each goal.

            </p>

            <div class="row g-3">

                @forelse($challenges as $challenge)

                    @php

                        $participation = $challenge->userChallenges->first();

                        $percentage = $participation
                            ? max(0, min(100, ($participation->progress / max(1, $challenge->target_value)) * 100))
                            : 0;

                        $isCompleted = $participation
                            && $participation->status === 'completed';

                    @endphp

                    <div class="col-md-6 col-xxl-4">

                        <article class="challenge-card">

                            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">

                                <div class="challenge-icon">

                                    <i class="bi {{ $isCompleted ? 'bi-patch-check' : 'bi-trophy' }}"></i>

                                </div>

                                <div class="points-reward">

                                    <i class="bi bi-star me-1"></i>

                                    +{{ number_format($challenge->points_reward) }} pts

                                </div>

                            </div>

                            <div class="challenge-type">

                                {{ ucfirst(str_replace('_', ' ', $challenge->challenge_type)) }}

                            </div>

                            <h3 class="challenge-title">

                                {{ $challenge->title }}

                            </h3>

                            <p class="challenge-description">

                                {{ $challenge->description }}

                            </p>

                            <div class="target-info">

                                <i class="bi bi-bullseye me-2"></i>

                                Challenge Target:

                                <strong>{{ $challenge->target_value }}</strong>

                            </div>

                            <div class="challenge-bottom">

                                @if($participation)

                                    @if($isCompleted)

                                        <span class="status-label status-completed">

                                            <i class="bi bi-check-circle"></i>

                                            Completed

                                        </span>

                                    @elseif($participation->status === 'in_progress')

                                        <span class="status-label status-progress">

                                            <i class="bi bi-hourglass-split"></i>

                                            In Progress

                                        </span>

                                    @else

                                        <span class="status-label status-other">

                                            {{ ucfirst(str_replace('_', ' ', $participation->status)) }}

                                        </span>

                                    @endif

                                    <div class="progress-info">

                                        <span>Your progress</span>

                                        <span class="progress-percentage">

                                            {{ round($percentage) }}%

                                        </span>

                                    </div>

                                    <div class="progress"
                                         role="progressbar"
                                         aria-label="Challenge progress"
                                         aria-valuenow="{{ round($percentage) }}"
                                         aria-valuemin="0"
                                         aria-valuemax="100">

                                        <div class="progress-bar {{ $isCompleted ? 'completed' : '' }}"
                                             style="width: {{ $percentage }}%">

                                        </div>

                                    </div>

                                    <div class="small text-muted">

                                        {{ $participation->progress }}

                                        /

                                        {{ $challenge->target_value }}

                                        completed

                                    </div>

                                    @if($isCompleted)

                                        <div class="completion-message">

                                            <i class="bi bi-check-circle me-1"></i>

                                            Congratulations! You have completed this challenge.

                                        </div>

                                    @endif

                                @else

                                    <span class="status-label status-available">

                                        <i class="bi bi-unlock"></i>

                                        Available to Join

                                    </span>

                                    <form action="{{ route('customer.challenges.join', $challenge->id) }}"
                                          method="POST">

                                        @csrf

                                        <button type="submit" class="btn-join">

                                            Join Challenge

                                            <i class="bi bi-arrow-right"></i>

                                        </button>

                                    </form>

                                @endif

                            </div>

                        </article>

                    </div>

                @empty

                    <div class="col-12">

                        <div class="empty-state">

                            <i class="bi bi-trophy"></i>

                            <h5>No Active Challenges</h5>

                            <p>

                                New challenges will appear here
                                when they become available.

                            </p>

                        </div>

                    </div>

                @endforelse

            </div>

        </section>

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
