<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Rewards | ZUS Coffee</title>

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

        /* REWARDS BANNER */

        .rewards-banner {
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
            font-size: 10px;
            letter-spacing: 2px;
            margin-bottom: 15px;
            color: #D5DDEB;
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

        .history-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            background: var(--cream);
            color: var(--navy);
            border: 1px solid var(--cream);
            padding: 12px 18px;
            text-decoration: none;
            font-size: 13px;
            border-radius: 2px;
            width: fit-content;
        }

        .history-link:hover {
            background: transparent;
            color: var(--cream);
        }

        .balance-panel {
            background: var(--dark-navy);
            padding: 35px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .balance-icon {
            font-size: 30px;
            color: #D5DDEB;
            margin-bottom: 20px;
        }

        .balance-label {
            color: #D5DDEB;
            font-size: 11px;
            letter-spacing: 1.5px;
        }

        .balance-value {
            color: var(--cream);
            font-size: clamp(40px, 5vw, 65px);
            font-weight: 600;
            letter-spacing: -2px;
            line-height: 1.2;
            margin: 12px 0;
            overflow-wrap: anywhere;
        }

        .balance-unit {
            font-size: 13px;
            color: #D5DDEB;
        }

        .earn-link {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            color: var(--cream);
            text-decoration: none;
            font-size: 12px;
            padding-top: 18px;
            margin-top: 25px;
            border-top: 1px solid rgba(255,255,255,0.2);
        }

        .earn-link:hover {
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

        /* REWARD CARDS */

        .reward-card {
            background: var(--white);
            border: 1px solid var(--border) !important;
            border-radius: 2px !important;
            overflow: hidden;
            height: 100%;
            display: flex;
            flex-direction: column;
            box-shadow: none !important;
            transition: border-color 0.2s ease;
        }

        .reward-card:hover {
            border-color: var(--navy) !important;
        }

        .reward-media {
            position: relative;
            background: var(--light-blue);
        }

        .reward-image {
            width: 100%;
            height: 230px;
            object-fit: cover;
            display: block;
            border-radius: 0 !important;
        }

        .reward-placeholder {
            height: 230px;
            background: var(--light-blue);
            color: var(--navy);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 65px;
        }

        .stock-label {
            position: absolute;
            top: 15px;
            right: 15px;
            background: var(--cream);
            color: var(--navy);
            padding: 7px 12px;
            font-size: 11px;
            font-weight: 500;
            border-radius: 2px;
        }

        .stock-unavailable {
            background: #FBE8E8;
            color: #A33B3B;
        }

        .reward-content {
            padding: 25px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .reward-category {
            color: var(--muted);
            font-size: 10px;
            letter-spacing: 1.2px;
            margin-bottom: 10px;
        }

        .reward-title {
            color: var(--navy);
            font-size: 22px;
            font-weight: 600;
            letter-spacing: -0.5px;
            margin-bottom: 12px;
            overflow-wrap: anywhere;
        }

        .reward-description {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
            margin-bottom: 22px;
            overflow-wrap: anywhere;
        }

        .reward-bottom {
            margin-top: auto;
        }

        .reward-cost {
            background: var(--soft-cream);
            padding: 16px;
            margin-bottom: 20px;
        }

        .cost-label {
            color: var(--muted);
            font-size: 10px;
            letter-spacing: 1px;
            margin-bottom: 5px;
        }

        .cost-value {
            color: var(--navy);
            font-size: 25px;
            font-weight: 600;
            letter-spacing: -0.5px;
        }

        .cost-unit {
            color: var(--muted);
            font-size: 12px;
            font-weight: 400;
        }

        /* AVAILABILITY */

        .availability {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 12px;
            line-height: 1.6;
            margin-bottom: 15px;
        }

        .available {
            color: #28734A;
        }

        .insufficient {
            color: #926300;
        }

        .unavailable {
            color: #A33B3B;
        }

        .reward-progress {
            height: 7px;
            background: var(--light-blue);
            border-radius: 2px;
            margin-bottom: 12px;
        }

        .reward-progress .progress-bar {
            background: var(--navy);
        }

        .reward-progress .progress-bar.eligible {
            background: #28734A;
        }

        /* REDEMPTION BUTTONS */

        .btn-redeem {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            background: var(--navy);
            color: var(--cream);
            border: 1px solid var(--navy);
            border-radius: 2px;
            padding: 13px 15px;
            font-size: 13px;
            font-weight: 500;
        }

        .btn-redeem:hover {
            background: var(--dark-navy);
            color: var(--cream);
        }

        .btn-redeem:disabled {
            background: #E6E7E8;
            border-color: #E6E7E8;
            color: #68717C;
            cursor: not-allowed;
        }

        /* HOW IT WORKS */

        .how-section {
            background: var(--soft-cream);
            border: 1px solid var(--border);
            padding: 30px;
            margin-top: 35px;
        }

        .how-step {
            display: flex;
            align-items: flex-start;
            gap: 15px;
            padding: 15px 0;
        }

        .step-icon {
            width: 42px;
            height: 42px;
            background: var(--white);
            color: var(--navy);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .how-step h6 {
            color: var(--navy);
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 7px;
        }

        .how-step p {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.7;
            margin-bottom: 0;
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

            .rewards-banner {
                grid-template-columns: 1fr;
            }

            .banner-content,
            .balance-panel {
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
            .balance-panel,
            .how-section {
                padding: 25px;
            }

            .reward-content {
                padding: 20px;
            }

            .reward-image,
            .reward-placeholder {
                height: 200px;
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

        <a href="{{ route('customer.rewards.index') }}"
           class="active"
           aria-current="page">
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

                <h4>My Rewards</h4>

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

        <!-- REWARDS BANNER -->

        <section class="rewards-banner">

            <div class="banner-content">

                <div class="eyebrow">
                    GOOD COFFEE. GREAT REWARDS.
                </div>

                <h1>You've earned it.</h1>

                <p>

                    Turn your everyday coffee moments into
                    something rewarding. Discover exclusive
                    rewards and redeem them with your loyalty points.

                </p>

                <a href="{{ route('customer.rewards.history') }}"
                   class="history-link">

                    <i class="bi bi-clock-history"></i>

                    Redemption History

                    <i class="bi bi-arrow-right"></i>

                </a>

            </div>

            <div class="balance-panel">

                <div class="balance-icon">

                    <i class="bi bi-star"></i>

                </div>

                <div class="balance-label">

                    YOUR AVAILABLE POINTS

                </div>

                <div class="balance-value">

                    {{ number_format($totalPoints) }}

                </div>

                <div class="balance-unit">

                    Loyalty points

                </div>

                <a href="{{ route('customer.challenges.index') }}"
                   class="earn-link">

                    Earn more points

                    <i class="bi bi-arrow-right"></i>

                </a>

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

        <!-- REWARDS CATALOGUE -->

        <section>

            <div class="section-eyebrow">

                SOMETHING TO LOOK FORWARD TO

            </div>

            <h2 class="section-title">

                Explore your rewards.

            </h2>

            <p class="section-description">

                Choose your favourite reward and use
                your available loyalty points to redeem it.

            </p>

            <div class="row g-3">

                @forelse($rewards as $reward)

                    @php

                        $hasEnoughPoints =
                            $totalPoints >= $reward->points_required;

                        $inStock = $reward->stock > 0;

                        $canRedeem =
                            $hasEnoughPoints
                            && $inStock
                            && $reward->is_active;

                        $pointsNeeded = max(
                            0,
                            $reward->points_required - $totalPoints
                        );

                        $percentage = $reward->points_required > 0
                            ? max(0, min(
                                100,
                                ($totalPoints / $reward->points_required) * 100
                            ))
                            : 100;

                    @endphp

                    <div class="col-md-6 col-xxl-4">

                        <article class="reward-card">

                            <!-- REWARD IMAGE -->

                            <div class="reward-media">

                                @if($reward->reward_image)

                                    <img src="{{ asset('storage/' . $reward->reward_image) }}"
                                         class="reward-image"
                                         alt="{{ $reward->reward_name }}"
                                         loading="lazy">

                                @else

                                    <div class="reward-placeholder">

                                        <i class="bi bi-gift"></i>

                                    </div>

                                @endif

                                <span class="stock-label {{ !$inStock ? 'stock-unavailable' : '' }}">

                                    @if(!$inStock)

                                        Out of Stock

                                    @else

                                        {{ $reward->stock }} remaining

                                    @endif

                                </span>

                            </div>

                            <!-- REWARD INFORMATION -->

                            <div class="reward-content">

                                <div class="reward-category">

                                    ZUS LOYALTY REWARD

                                </div>

                                <h3 class="reward-title">

                                    {{ $reward->reward_name }}

                                </h3>

                                <p class="reward-description">

                                    {{ $reward->description ?? 'Redeem this reward using your accumulated loyalty points.' }}

                                </p>

                                <div class="reward-bottom">

                                    <div class="reward-cost">

                                        <div class="cost-label">

                                            POINTS REQUIRED

                                        </div>

                                        <div class="cost-value">

                                            {{ number_format($reward->points_required) }}

                                            <span class="cost-unit">
                                                points
                                            </span>

                                        </div>

                                    </div>

                                    <!-- POINTS PROGRESS -->

                                    <div class="d-flex justify-content-between small text-muted mb-2">

                                        <span>Your points progress</span>

                                        <strong>

                                            {{ round($percentage) }}%

                                        </strong>

                                    </div>

                                    <div class="progress reward-progress"
                                         role="progressbar"
                                         aria-label="Points progress towards reward"
                                         aria-valuenow="{{ round($percentage) }}"
                                         aria-valuemin="0"
                                         aria-valuemax="100">

                                        <div class="progress-bar {{ $hasEnoughPoints ? 'eligible' : '' }}"
                                             style="width: {{ $percentage }}%">

                                        </div>

                                    </div>

                                    <!-- AVAILABILITY STATUS -->

                                    @if(!$reward->is_active)

                                        <div class="availability unavailable">

                                            <i class="bi bi-x-circle"></i>

                                            Reward unavailable

                                        </div>

                                    @elseif(!$inStock)

                                        <div class="availability unavailable">

                                            <i class="bi bi-x-circle"></i>

                                            Currently out of stock

                                        </div>

                                    @elseif(!$hasEnoughPoints)

                                        <div class="availability insufficient">

                                            <i class="bi bi-info-circle"></i>

                                            {{ number_format($pointsNeeded) }}
                                            more points needed

                                        </div>

                                    @else

                                        <div class="availability available">

                                            <i class="bi bi-check-circle"></i>

                                            Available for redemption

                                        </div>

                                    @endif

                                    <!-- REDEMPTION FORM -->

                                    @if($canRedeem)

                                        <form action="{{ route('customer.rewards.redeem', $reward->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure you want to redeem this reward? The required points will be deducted from your balance.')">

                                            @csrf

                                            <button type="submit"
                                                    class="btn-redeem">

                                                <i class="bi bi-gift"></i>

                                                Redeem Reward

                                                <i class="bi bi-arrow-right"></i>

                                            </button>

                                        </form>

                                    @else

                                        <button type="button"
                                                class="btn-redeem"
                                                disabled>

                                            <i class="bi bi-lock"></i>

                                            @if(!$reward->is_active)

                                                Reward Unavailable

                                            @elseif(!$inStock)

                                                Out of Stock

                                            @else

                                                Not Enough Points

                                            @endif

                                        </button>

                                    @endif

                                </div>

                            </div>

                        </article>

                    </div>

                @empty

                    <div class="col-12">

                        <div class="empty-state">

                            <i class="bi bi-gift"></i>

                            <h5>No Rewards Available</h5>

                            <p>

                                There are currently no active
                                rewards available for redemption.

                            </p>

                        </div>

                    </div>

                @endforelse

            </div>

        </section>

        <!-- HOW REDEMPTION WORKS -->

        <section class="how-section">

            <div class="section-eyebrow">

                YOUR REWARDS JOURNEY

            </div>

            <h2 class="section-title">

                How it works.

            </h2>

            <div class="row g-3">

                <div class="col-md-4">

                    <div class="how-step">

                        <div class="step-icon">

                            <i class="bi bi-star"></i>

                        </div>

                        <div>

                            <h6>01. Earn Points</h6>

                            <p>

                                Collect loyalty points through
                                recorded purchases and completed challenges.

                            </p>

                        </div>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="how-step">

                        <div class="step-icon">

                            <i class="bi bi-gift"></i>

                        </div>

                        <div>

                            <h6>02. Choose a Reward</h6>

                            <p>

                                Select an available reward
                                that matches your points balance.

                            </p>

                        </div>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="how-step">

                        <div class="step-icon">

                            <i class="bi bi-ticket-perforated"></i>

                        </div>

                        <div>

                            <h6>03. Redeem and View</h6>

                            <p>

                                Confirm your redemption and
                                view the reward details in
                                your redemption history.

                            </p>

                        </div>

                    </div>

                </div>

            </div>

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
