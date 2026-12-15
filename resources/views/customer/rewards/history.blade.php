<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Redemption History | ZUS Coffee</title>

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

        /* HISTORY BANNER */

        .history-banner {
            background: var(--navy);
            color: var(--cream);
            padding: 40px;
            display: grid;
            grid-template-columns: 1fr 160px;
            align-items: center;
            gap: 25px;
            margin-bottom: 30px;
            border-radius: 2px;
        }

        .eyebrow {
            color: #D5DDEB;
            font-size: 10px;
            letter-spacing: 2px;
            margin-bottom: 15px;
        }

        .history-banner h1 {
            color: var(--cream);
            font-size: clamp(28px, 4vw, 42px);
            font-weight: 600;
            letter-spacing: -1px;
            margin-bottom: 15px;
        }

        .history-banner p {
            color: #D5DDEB;
            font-size: 14px;
            line-height: 1.8;
            max-width: 550px;
            margin-bottom: 25px;
        }

        .banner-icon {
            font-size: 95px;
            color: #D5DDEB;
            text-align: center;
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
            padding: 12px 18px;
            font-size: 13px;
            text-decoration: none;
        }

        .btn-cream:hover {
            background: transparent;
            color: var(--cream);
        }

        /* SUMMARY CARD */

        .summary-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 2px;
            padding: 25px;
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 30px;
        }

        .summary-icon {
            width: 60px;
            height: 60px;
            background: var(--light-blue);
            color: var(--navy);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            flex-shrink: 0;
        }

        .summary-label {
            font-size: 11px;
            letter-spacing: 1px;
            color: var(--muted);
            margin-bottom: 5px;
        }

        .summary-value {
            color: var(--navy);
            font-size: 32px;
            font-weight: 600;
            line-height: 1.2;
        }

        .summary-description {
            color: var(--muted);
            font-size: 12px;
            margin-top: 5px;
        }

        /* REDEMPTION TABLE */

        .history-panel {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 2px;
            padding: 25px;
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
            line-height: 1.7;
            margin-bottom: 25px;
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
            border: none;
            white-space: nowrap;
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

        .reward-info {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 180px;
        }

        .reward-icon {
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

        .reward-name {
            color: var(--navy);
            font-weight: 600;
        }

        .redemption-code {
            display: inline-block;
            background: var(--soft-cream);
            color: var(--navy);
            border: 1px dashed #AABBD5;
            padding: 8px 12px;
            font-family: monospace;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        .points-spent {
            color: #A33B3B;
            font-weight: 600;
            white-space: nowrap;
        }

        .date-text {
            color: var(--muted);
            font-size: 12px;
            white-space: nowrap;
        }

        /* STATUS LABELS */

        .status-label {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 11px;
            border-radius: 2px;
            font-size: 11px;
            font-weight: 500;
            white-space: nowrap;
        }

        .status-pending {
            background: #FFF3D6;
            color: #926300;
        }

        .status-collected {
            background: #E6F2E9;
            color: #28734A;
        }

        .status-other {
            background: var(--soft-cream);
            color: var(--muted);
        }

        /* PAGINATION */

        .pagination-area {
            padding-top: 25px;
        }

        .pagination {
            flex-wrap: wrap;
            gap: 3px;
            margin-bottom: 0;
        }

        .page-link {
            color: var(--navy);
            border-radius: 2px !important;
            font-size: 13px;
        }

        .page-item.active .page-link {
            background: var(--navy);
            border-color: var(--navy);
            color: var(--cream);
        }

        /* EMPTY STATE */

        .empty-state {
            text-align: center;
            padding: 60px 20px;
        }

        .empty-state > i {
            font-size: 45px;
            color: var(--navy);
        }

        .empty-state h5 {
            color: var(--navy);
            margin-top: 20px;
        }

        .empty-state p {
            color: var(--muted);
            font-size: 13px;
            margin-bottom: 20px;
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

        /* INFORMATION PANEL */

        .information-panel {
            background: var(--soft-cream);
            border: 1px solid var(--border);
            padding: 25px;
            display: flex;
            align-items: flex-start;
            gap: 18px;
            margin-top: 30px;
        }

        .information-icon {
            color: var(--navy);
            font-size: 25px;
            flex-shrink: 0;
        }

        .information-panel h6 {
            color: var(--navy);
            font-weight: 600;
            margin-bottom: 8px;
        }

        .information-panel p {
            color: var(--muted);
            font-size: 13px;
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

            .history-banner {
                grid-template-columns: 1fr;
                padding: 25px;
            }

            .banner-icon {
                display: none;
            }

            .history-panel,
            .summary-card,
            .information-panel {
                padding: 18px;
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

        <a href="{{ route('customer.rewards.history') }}"
           class="active"
           aria-current="page">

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

                <h4>Redemption History</h4>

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

        <!-- HISTORY BANNER -->

        <section class="history-banner">

            <div>

                <div class="eyebrow">

                    EVERY REWARD TELLS A STORY

                </div>

                <h1>Your rewards journey.</h1>

                <p>

                    Keep track of the rewards you have redeemed,
                    your redemption codes and the points you have
                    exchanged along your coffee journey.

                </p>

                <a href="{{ route('customer.rewards.index') }}"
                   class="btn-cream">

                    <i class="bi bi-arrow-left"></i>

                    Explore Rewards

                </a>

            </div>

            <div class="banner-icon" aria-hidden="true">

                <i class="bi bi-ticket-perforated"></i>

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

        <!-- REDEMPTION SUMMARY -->

        <section class="summary-card">

            <div class="summary-icon">

                <i class="bi bi-gift"></i>

            </div>

            <div>

                <div class="summary-label">

                    TOTAL REDEMPTIONS

                </div>

                <div class="summary-value">

                    {{ number_format($redemptions->total()) }}

                </div>

                <div class="summary-description">

                    Your recorded reward redemptions.

                </div>

            </div>

        </section>

        <!-- REDEMPTION HISTORY -->

        <section class="history-panel">

            <div class="section-eyebrow">

                YOUR REWARD RECORDS

            </div>

            <h2 class="section-title">

                Redeemed rewards

            </h2>

            <p class="section-description">

                View your redemption details, points spent,
                redemption codes and current reward status.

            </p>

            <div class="table-responsive">

                <table class="table align-middle">

                    <thead>

                        <tr>

                            <th scope="col">No.</th>

                            <th scope="col">Reward</th>

                            <th scope="col">Redemption Code</th>

                            <th scope="col">Points Spent</th>

                            <th scope="col">Status</th>

                            <th scope="col">Redeemed Date</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($redemptions as $redemption)

                            <tr>

                                <td>

                                    {{ $loop->iteration + ($redemptions->currentPage() - 1) * $redemptions->perPage() }}

                                </td>

                                <td>

                                    <div class="reward-info">

                                        <div class="reward-icon">

                                            <i class="bi bi-gift"></i>

                                        </div>

                                        <div class="reward-name">

                                            {{ $redemption->reward->reward_name ?? 'Reward unavailable' }}

                                        </div>

                                    </div>

                                </td>

                                <td>

                                    <span class="redemption-code">

                                        {{ $redemption->redemption_code }}

                                    </span>

                                </td>

                                <td>

                                    <span class="points-spent">

                                        {{ number_format($redemption->points_spent) }} pts

                                    </span>

                                </td>

                                <td>

                                    @if($redemption->status === 'pending')

                                        <span class="status-label status-pending">

                                            <i class="bi bi-clock"></i>

                                            Pending

                                        </span>

                                    @elseif($redemption->status === 'collected')

                                        <span class="status-label status-collected">

                                            <i class="bi bi-check-circle"></i>

                                            Collected

                                        </span>

                                    @else

                                        <span class="status-label status-other">

                                            {{ ucfirst(str_replace('_', ' ', $redemption->status)) }}

                                        </span>

                                    @endif

                                </td>

                                <td>

                                    <span class="date-text">

                                        {{ $redemption->redeemed_at
                                            ? $redemption->redeemed_at->format('d M Y, h:i A')
                                            : '-' }}

                                    </span>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="6">

                                    <div class="empty-state">

                                        <i class="bi bi-clock-history"></i>

                                        <h5>No Redemption History</h5>

                                        <p>

                                            You have not redeemed any rewards yet.
                                            Explore available rewards to get started.

                                        </p>

                                        <a href="{{ route('customer.rewards.index') }}"
                                           class="btn-navy">

                                            Explore Rewards

                                            <i class="bi bi-arrow-right"></i>

                                        </a>

                                    </div>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            @if($redemptions->hasPages())

                <div class="pagination-area">

                    {{ $redemptions->links('pagination::bootstrap-5') }}

                </div>

            @endif

        </section>

        <!-- INFORMATION -->

        <section class="information-panel">

            <div class="information-icon">

                <i class="bi bi-info-circle"></i>

            </div>

            <div>

                <h6>About your redemption codes</h6>

                <p>

                    Each redeemed reward has a unique redemption code.
                    Keep your code for reference and check the status
                    of your reward through this page.

                </p>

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
