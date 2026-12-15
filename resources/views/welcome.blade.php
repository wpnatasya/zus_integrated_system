<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ZUS Coffee | Integrated Management System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/zus-theme.css') }}">

    <style>

        :root {
            --navy: #00205B;
            --dark-navy: #001638;
            --cream: #F8F7F2;
            --soft-cream: #F0EFE9;
            --white: #FFFFFF;
            --muted: #68717C;
            --border: #DADDDC;
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            font-family: 'DM Sans', Arial, sans-serif !important;
            background: var(--cream) !important;
            color: var(--navy) !important;
            -webkit-font-smoothing: antialiased;
        }

        h1, h2, h3, h4, h5, h6 {
            font-weight: 600;
            letter-spacing: -0.5px;
        }

        a {
            transition: all 0.2s ease;
        }

        /* Announcement */

        .announcement {
            background: var(--navy);
            color: var(--cream);
            text-align: center;
            padding: 10px 15px;
            font-size: 11px;
            font-weight: 500;
            letter-spacing: 1.5px;
        }

        /* Navigation */

        .main-navigation {
            background: var(--cream);
            border-bottom: 1px solid var(--border);
            padding: 24px 0;
        }

        .brand-wordmark {
            color: var(--navy);
            font-size: 29px;
            font-weight: 700;
            letter-spacing: -1px;
            line-height: 1;
        }

        .brand-label {
            color: var(--muted);
            font-size: 9px;
            font-weight: 500;
            letter-spacing: 1.5px;
            margin-top: 8px;
        }

        .navigation-link {
            color: var(--navy);
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
        }

        .navigation-link:hover {
            color: var(--muted);
        }

        /* Buttons */

        .button-navy,
        .button-outline,
        .button-cream,
        .button-cream-outline {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            padding: 13px 26px;
            border-radius: 2px;
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .button-navy {
            background: var(--navy);
            color: var(--cream);
            border: 1px solid var(--navy);
        }

        .button-navy:hover {
            background: var(--dark-navy);
            border-color: var(--dark-navy);
            color: var(--cream);
        }

        .button-outline {
            background: transparent;
            color: var(--navy);
            border: 1px solid var(--navy);
        }

        .button-outline:hover {
            background: var(--navy);
            color: var(--cream);
        }

        .button-cream {
            background: var(--cream);
            color: var(--navy);
            border: 1px solid var(--cream);
        }

        .button-cream:hover {
            background: var(--soft-cream);
            color: var(--navy);
        }

        .button-cream-outline {
            background: transparent;
            color: var(--cream);
            border: 1px solid var(--cream);
        }

        .button-cream-outline:hover {
            background: var(--cream);
            color: var(--navy);
        }

        /* Hero Section */

        .hero-section {
            background: var(--navy);
            color: var(--cream);
            overflow: hidden;
        }

        .hero-content {
            padding: 90px 12%;
        }

        .hero-eyebrow {
            color: #D5DDEB;
            font-size: 11px;
            font-weight: 500;
            letter-spacing: 2.5px;
            margin-bottom: 25px;
        }

        .hero-title {
            color: var(--cream);
            font-size: clamp(48px, 6vw, 85px);
            font-weight: 600;
            line-height: 1.05;
            letter-spacing: -2.5px;
            margin-bottom: 18px;
        }

        .hero-subtitle {
            color: var(--cream);
            font-size: clamp(20px, 2.5vw, 28px);
            font-weight: 400;
            line-height: 1.4;
            letter-spacing: -0.5px;
            margin-bottom: 25px;
        }

        .hero-description {
            color: #DCE2EC;
            font-size: 15px;
            font-weight: 400;
            line-height: 1.9;
            max-width: 480px;
            margin-bottom: 32px;
        }

        .hero-image-wrapper {
            position: relative;
            min-height: 560px;
            height: 100%;
            background: var(--soft-cream);
            overflow: hidden;
        }

        .hero-image {
            position: absolute;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
        }

        /* Brand Strip */

        .brand-strip {
            background: var(--dark-navy);
            color: var(--cream);
            text-align: center;
            padding: 22px 15px;
        }

        .brand-strip span {
            font-size: 11px;
            font-weight: 500;
            letter-spacing: 2px;
        }

        /* Section Headings */

        .section-eyebrow {
            color: var(--muted);
            font-size: 11px;
            font-weight: 500;
            letter-spacing: 2px;
            margin-bottom: 15px;
        }

        .section-heading {
            color: var(--navy);
            font-size: clamp(30px, 4vw, 44px);
            font-weight: 600;
            letter-spacing: -1.5px;
            line-height: 1.2;
        }

        .section-description {
            color: var(--muted);
            font-size: 15px;
            font-weight: 400;
            line-height: 1.8;
            max-width: 650px;
            margin: 15px auto 0;
        }

        /* Portal Section */

        .portal-section {
            background: var(--cream);
            padding: 90px 0;
        }

        .portal-card {
            background: var(--cream);
            border: 1px solid var(--border);
            border-top: 3px solid var(--navy);
            border-radius: 0;
            padding: 35px;
            height: 100%;
            display: flex;
            flex-direction: column;
            transition: all 0.25s ease;
        }

        .portal-card:hover {
            background: var(--white);
            transform: translateY(-4px);
            box-shadow: 0 8px 25px rgba(0, 32, 91, 0.06);
        }

        .portal-number {
            color: var(--muted);
            font-size: 11px;
            font-weight: 500;
            letter-spacing: 1.5px;
        }

        .portal-icon {
            color: var(--navy);
            font-size: 38px;
            margin: 25px 0;
        }

        .portal-card h3 {
            color: var(--navy);
            font-size: 25px;
            font-weight: 600;
            margin-bottom: 16px;
        }

        .portal-card p {
            color: var(--muted);
            font-size: 14px;
            font-weight: 400;
            line-height: 1.8;
            flex-grow: 1;
            margin-bottom: 28px;
        }

        .portal-note {
            color: var(--muted);
            font-size: 11px;
            line-height: 1.7;
            margin-top: 18px;
        }

        .restricted-access {
            background: var(--soft-cream);
            color: var(--muted);
            padding: 14px;
            font-size: 12px;
            text-align: center;
        }

        /* Features */

        .feature-section {
            background: var(--soft-cream);
            padding: 80px 0;
            border-top: 1px solid var(--border);
        }

        .feature-item {
            padding: 25px;
            height: 100%;
        }

        .feature-icon {
            color: var(--navy);
            font-size: 34px;
            display: block;
            margin-bottom: 20px;
        }

        .feature-item h5 {
            color: var(--navy);
            font-size: 17px;
            font-weight: 600;
            margin-bottom: 12px;
        }

        .feature-item p {
            color: var(--muted);
            font-size: 14px;
            font-weight: 400;
            line-height: 1.8;
        }

        /* Footer */

        .main-footer {
            background: var(--navy);
            color: var(--cream);
            padding: 60px 0 25px;
        }

        .footer-wordmark {
            color: var(--cream);
            font-size: 34px;
            font-weight: 600;
            letter-spacing: -1px;
            margin-bottom: 20px;
        }

        .footer-heading {
            color: var(--cream);
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 22px;
        }

        .footer-description {
            color: #D5DDEB;
            font-size: 13px;
            line-height: 1.9;
            max-width: 370px;
        }

        .footer-link {
            display: block;
            color: #D5DDEB;
            font-size: 13px;
            font-weight: 400;
            text-decoration: none;
            margin-bottom: 14px;
        }

        .footer-link:hover {
            color: var(--white);
        }

        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.2);
            margin-top: 35px;
            padding-top: 25px;
            color: #D5DDEB;
            font-size: 11px;
            line-height: 1.8;
        }

        /* Responsive Design */

        @media (max-width: 991px) {

            .hero-content {
                padding: 65px 8%;
            }

            .hero-image-wrapper {
                min-height: 420px;
            }

        }

        @media (max-width: 767px) {

            .main-navigation {
                padding: 18px 0;
            }

            .brand-wordmark {
                font-size: 23px;
            }

            .brand-label {
                font-size: 8px;
                letter-spacing: 0.8px;
            }

            .hero-content {
                padding: 55px 25px;
            }

            .hero-title {
                font-size: 48px;
                letter-spacing: -1.5px;
            }

            .hero-subtitle {
                font-size: 21px;
            }

            .hero-image-wrapper {
                min-height: 350px;
            }

            .portal-section,
            .feature-section {
                padding: 55px 0;
            }

            .portal-card {
                padding: 25px;
            }

            .button-navy,
            .button-outline {
                padding: 11px 17px;
            }

            .announcement {
                font-size: 9px;
                letter-spacing: 0.8px;
            }

        }

    </style>

</head>

<body>

@php

    $currentRole = auth()->user()?->role;

    $dashboardUrl = match ($currentRole) {
        'customer' => url('/customer/dashboard'),
        'branch_manager' => url('/branch-manager/dashboard'),
        'admin' => url('/admin/dashboard'),
        default => route('login'),
    };

    $portals = [

        [
            'number' => '01',
            'role' => 'customer',
            'icon' => 'bi-cup-hot',
            'title' => 'Customer',
            'description' => 'Make every coffee count. Earn loyalty points, complete challenges, unlock badges and redeem exciting rewards.',
            'note' => 'Public registration is available for customers.',
        ],

        [
            'number' => '02',
            'role' => 'branch_manager',
            'icon' => 'bi-shop',
            'title' => 'Branch Manager',
            'description' => 'Manage outlet operations, submit maintenance reports and track the progress of operational issues.',
            'note' => 'Access is available to assigned branch managers.',
        ],

        [
            'number' => '03',
            'role' => 'admin',
            'icon' => 'bi-grid-1x2',
            'title' => 'Administrator',
            'description' => 'Manage users, outlets, products, transactions, loyalty programmes, maintenance requests and business analytics.',
            'note' => 'Restricted to authorised administrator accounts.',
        ],

    ];

@endphp

<!-- ANNOUNCEMENT BAR -->

<div class="announcement">
    ZUS COFFEE &nbsp; | &nbsp; INTEGRATED MANAGEMENT SYSTEM
</div>

<!-- NAVIGATION -->

<nav class="main-navigation">

    <div class="container">

        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">

            <a href="{{ url('/') }}"
   class="d-flex align-items-center gap-3 text-decoration-none">

    <img src="{{ asset('images/zus-logo.png') }}"
         alt="ZUS Coffee Logo"
         style="width: 100px; height: 100px; object-fit: contain;">

    <div>
        <div class="brand-wordmark">
            ZUS COFFEE
        </div>

        <div class="brand-label">
            INTEGRATED MANAGEMENT SYSTEM
        </div>
    </div>

</a>

            <div class="d-none d-lg-flex align-items-center gap-4">

                <a href="{{ url('/') }}"
                   class="navigation-link">
                    Home
                </a>

                <a href="#portals"
                   class="navigation-link">
                    Our Portals
                </a>

                <a href="#features"
                   class="navigation-link">
                    Features
                </a>

            </div>

            <div class="d-flex align-items-center gap-2 flex-wrap">

                @guest

                    <a href="{{ route('login') }}"
                       class="button-outline">
                        Login
                    </a>

                    <a href="{{ route('register') }}"
                       class="button-navy">
                        Register
                    </a>

                @else

                    <a href="{{ $dashboardUrl }}"
                       class="button-navy">
                        My Dashboard
                    </a>

                    <form method="POST"
                          action="{{ route('logout') }}"
                          class="m-0">

                        @csrf

                        <button type="submit"
                                class="button-outline">
                            Logout
                        </button>

                    </form>

                @endguest

            </div>

        </div>

    </div>

</nav>

<!-- HERO SECTION -->

<section class="hero-section">

    <div class="container-fluid p-0">

        <div class="row g-0 align-items-stretch">

            <div class="col-lg-6 d-flex align-items-center">

                <div class="hero-content">

                    <div class="hero-eyebrow">
                        CONNECT. ENGAGE. REWARD.
                    </div>

                    <h1 class="hero-title">
                        ZUS COFFEE
                    </h1>

                    <h2 class="hero-subtitle">
                        Integrated Management System
                    </h2>

                    <p class="hero-description">
                        A smarter, connected coffee experience.
                        Discover customer rewards, interactive
                        challenges and seamless outlet management
                        through one integrated digital platform.
                    </p>

                    <div class="d-flex flex-wrap gap-3">

                        @guest

                            <a href="{{ route('register') }}"
                               class="button-cream">

                                Get Started

                                <i class="bi bi-arrow-right"></i>

                            </a>

                        @else

                            <a href="{{ $dashboardUrl }}"
                               class="button-cream">

                                My Dashboard

                                <i class="bi bi-arrow-right"></i>

                            </a>

                        @endguest

                        <a href="#portals"
                           class="button-cream-outline">

                            Explore Portals

                        </a>

                    </div>

                </div>

            </div>

            <div class="col-lg-6">

                <div class="hero-image-wrapper">

                    <img src="{{ asset('images/zus-hero.jpg') }}"
                         alt="ZUS Coffee beverages"
                         class="hero-image">

                </div>

            </div>

        </div>

    </div>

</section>

<!-- BRAND STRIP -->

<div class="brand-strip">

    <span>
        EVERY CUP. EVERY REWARD. ONE CONNECTED EXPERIENCE.
    </span>

</div>

<!-- PORTAL SECTION -->

<section class="portal-section" id="portals">

    <div class="container">

        <div class="text-center mb-5">

            <div class="section-eyebrow">
                YOUR DIGITAL EXPERIENCE
            </div>

            <h2 class="section-heading">
                Your experience starts here.
            </h2>

            <p class="section-description">
                A connected platform designed for customers,
                branch managers and administrators.
                Choose your portal to get started.
            </p>

        </div>

        <div class="row g-4">

            @foreach($portals as $portal)

                <div class="col-lg-4 col-md-6">

                    <div class="portal-card">

                        <div class="portal-number">
                            PORTAL / {{ $portal['number'] }}
                        </div>

                        <i class="bi {{ $portal['icon'] }} portal-icon"></i>

                        <h3>
                            {{ $portal['title'] }}
                        </h3>

                        <p>
                            {{ $portal['description'] }}
                        </p>

                        @guest

                            <a href="{{ route('login') }}"
                               class="button-navy w-100">

                                {{ $portal['title'] }} Login

                                <i class="bi bi-arrow-right"></i>

                            </a>

                            @if($portal['role'] === 'customer')

                                <a href="{{ route('register') }}"
                                   class="button-outline w-100 mt-2">

                                    Create Account

                                </a>

                            @endif

                        @else

                            @if($currentRole === $portal['role'])

                                <a href="{{ $dashboardUrl }}"
                                   class="button-navy w-100">

                                    My Dashboard

                                    <i class="bi bi-arrow-right"></i>

                                </a>

                            @else

                                <div class="restricted-access">

                                    <i class="bi bi-lock me-1"></i>

                                    {{ $portal['title'] }} Access Only

                                </div>

                            @endif

                        @endguest

                        <div class="portal-note">

                            {{ $portal['note'] }}

                        </div>

                    </div>

                </div>

            @endforeach

        </div>

    </div>

</section>

<!-- SYSTEM FEATURES -->

<section class="feature-section" id="features">

    <div class="container">

        <div class="text-center mb-5">

            <div class="section-eyebrow">
                BUILT FOR A BETTER EXPERIENCE
            </div>

            <h2 class="section-heading">
                One connected platform.
            </h2>

            <p class="section-description">
                Connecting customer engagement,
                business management and outlet operations.
            </p>

        </div>

        <div class="row g-3 text-center">

            <div class="col-lg-3 col-md-6">

                <div class="feature-item">

                    <i class="bi bi-trophy feature-icon"></i>

                    <h5>Gamification</h5>

                    <p>
                        Complete challenges, collect badges,
                        earn points and climb the leaderboard.
                    </p>

                </div>

            </div>

            <div class="col-lg-3 col-md-6">

                <div class="feature-item">

                    <i class="bi bi-gift feature-icon"></i>

                    <h5>Loyalty Rewards</h5>

                    <p>
                        Turn your coffee purchases into
                        exciting and redeemable rewards.
                    </p>

                </div>

            </div>

            <div class="col-lg-3 col-md-6">

                <div class="feature-item">

                    <i class="bi bi-tools feature-icon"></i>

                    <h5>Outlet Maintenance</h5>

                    <p>
                        Submit maintenance requests and
                        monitor outlet operational issues.
                    </p>

                </div>

            </div>

            <div class="col-lg-3 col-md-6">

                <div class="feature-item">

                    <i class="bi bi-bar-chart-line feature-icon"></i>

                    <h5>Reports & Analytics</h5>

                    <p>
                        Monitor business performance through
                        centralised reporting and analytics.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- FOOTER -->

<footer class="main-footer">

    <div class="container">

        <div class="row g-4">

            <div class="col-lg-5">

                <div class="footer-wordmark">
                    ZUS COFFEE
                </div>

                <p class="footer-description">

                    ZUS Coffee Integrated Management System.
                    An academic prototype connecting customer
                    loyalty, gamification and outlet management
                    through a unified digital platform.

                </p>

            </div>

            <div class="col-lg-3 col-6">

                <h5 class="footer-heading">
                    Explore
                </h5>

                <a href="{{ url('/') }}"
                   class="footer-link">
                    Home
                </a>

                <a href="#portals"
                   class="footer-link">
                    Our Portals
                </a>

                <a href="#features"
                   class="footer-link">
                    System Features
                </a>

            </div>

            <div class="col-lg-4 col-6">

                <h5 class="footer-heading">
                    Account
                </h5>

                @guest

                    <a href="{{ route('login') }}"
                       class="footer-link">
                        Login
                    </a>

                    <a href="{{ route('register') }}"
                       class="footer-link">
                        Create Account
                    </a>

                @else

                    <a href="{{ $dashboardUrl }}"
                       class="footer-link">
                        My Dashboard
                    </a>

                @endguest

                <a href="https://zuscoffee.com/"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="footer-link">

                    Official ZUS Coffee Website

                    <i class="bi bi-box-arrow-up-right ms-1"></i>

                </a>

            </div>

        </div>

        <div class="footer-bottom">

            <div class="d-flex justify-content-between flex-wrap gap-3">

                <div>

                    &copy; {{ date('Y') }}
                    ZUS Coffee Integrated Management System.

                </div>

                <div>
                    Academic Project Prototype
                </div>

            </div>

            <div class="mt-2">

                Developed for educational purposes.
                Not officially affiliated with ZUS Coffee.

            </div>

        </div>

    </div>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>