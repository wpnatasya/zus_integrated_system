<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Signature Creation | ZUS Coffee</title>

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

        /* SIGNATURE BANNER */

        .signature-banner {
            display: grid;
            grid-template-columns: 1.3fr 1fr;
            background: var(--navy);
            color: var(--cream);
            border-radius: 2px;
            overflow: hidden;
            margin-bottom: 30px;
        }

        .banner-content {
            padding: 45px 40px;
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
            font-size: clamp(30px, 4vw, 45px);
            font-weight: 600;
            letter-spacing: -1.2px;
            line-height: 1.2;
            margin-bottom: 18px;
        }

        .banner-content p {
            color: #D5DDEB;
            font-size: 14px;
            line-height: 1.8;
            margin-bottom: 0;
        }

        .banner-image {
            min-height: 280px;
            background:
                linear-gradient(rgba(0,22,56,0.15), rgba(0,22,56,0.3)),
                url("{{ asset('images/zus-hero.jpg') }}")
                center / cover no-repeat;
            background-color: var(--dark-navy);
        }

        /* UNLOCK PROGRESS */

        .unlock-panel {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 2px;
            padding: 28px;
            margin-bottom: 30px;
        }

        .unlock-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 25px;
        }

        .unlock-icon {
            width: 55px;
            height: 55px;
            background: var(--light-blue);
            color: var(--navy);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
            flex-shrink: 0;
        }

        .unlock-title {
            font-size: 20px;
            font-weight: 600;
            color: var(--navy);
            margin-bottom: 6px;
        }

        .unlock-description {
            color: var(--muted);
            font-size: 13px;
            margin-bottom: 0;
        }

        .status-label {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 9px 15px;
            border-radius: 2px;
            font-size: 12px;
            font-weight: 500;
        }

        .status-unlocked {
            background: #E6F2E9;
            color: #28734A;
        }

        .status-locked {
            background: #E9EBEE;
            color: #68717C;
        }

        .unlock-progress {
            height: 9px;
            background: var(--light-blue);
            border-radius: 2px;
            margin-bottom: 12px;
        }

        .unlock-progress .progress-bar {
            background: var(--navy) !important;
        }

        .unlock-progress.completed .progress-bar {
            background: #28734A !important;
        }

        .progress-caption {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            color: var(--muted);
            font-size: 12px;
        }

        .milestone-row {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-top: 25px;
        }

        .milestone {
            background: var(--soft-cream);
            border: 1px solid var(--border);
            padding: 16px 10px;
            text-align: center;
            color: var(--muted);
            font-size: 12px;
        }

        .milestone i {
            display: block;
            font-size: 22px;
            margin-bottom: 8px;
        }

        .milestone.complete {
            background: #E6F2E9;
            color: #28734A;
            border-color: #C9DFD0;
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
            font-size: 26px;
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

        /* SIGNATURE STUDIO */

        .studio-panel {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 2px;
            padding: 30px;
            margin-bottom: 35px;
        }

        .form-section {
            border-top: 1px solid var(--border);
            padding-top: 24px;
            margin-top: 25px;
        }

        .form-section-title {
            display: flex;
            align-items: center;
            gap: 12px;
            color: var(--navy);
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .step-number {
            width: 30px;
            height: 30px;
            background: var(--navy);
            color: var(--cream);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            flex-shrink: 0;
        }

        .form-label {
            color: var(--navy);
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 9px;
        }

        .form-control,
        .form-select {
            min-height: 48px;
            border: 1px solid var(--border);
            border-radius: 2px !important;
            font-size: 13px;
            padding: 12px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--navy);
            box-shadow: 0 0 0 3px rgba(0,32,91,0.08);
        }

        textarea.form-control {
            min-height: 110px;
        }

        .field-help {
            color: var(--muted);
            font-size: 11px;
            margin-top: 8px;
        }

        .required-mark {
            color: #A33B3B;
        }

        /* LIVE PREVIEW */

        .preview-panel {
            background: var(--soft-cream);
            border: 1px solid var(--border);
            padding: 22px;
            height: 100%;
        }

        .preview-visual {
            height: 230px;
            background: var(--navy);
            color: var(--cream);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            margin-bottom: 22px;
        }

        .preview-visual i {
            font-size: 90px;
        }

        .preview-visual img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .preview-name {
            color: var(--navy);
            font-size: 23px;
            font-weight: 600;
            margin-bottom: 12px;
            overflow-wrap: anywhere;
        }

        .preview-description {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
            overflow-wrap: anywhere;
        }

        .ingredient-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 15px;
            border-bottom: 1px solid var(--border);
            padding: 13px 0;
            font-size: 12px;
        }

        .ingredient-row:last-child {
            border-bottom: none;
        }

        .ingredient-label {
            color: var(--muted);
        }

        .ingredient-value {
            color: var(--navy);
            font-weight: 500;
            text-align: right;
            overflow-wrap: anywhere;
            min-width: 0;
        }

        /* BUTTONS */

        .btn-navy {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            background: var(--navy);
            color: var(--cream);
            border: 1px solid var(--navy);
            border-radius: 2px;
            padding: 13px 20px;
            font-size: 13px;
            text-decoration: none;
        }

        .btn-navy:hover {
            background: var(--dark-navy);
            color: var(--cream);
        }

        .save-area {
            border-top: 1px solid var(--border);
            padding-top: 25px;
            margin-top: 25px;
        }

        /* LOCKED STATE */

        .locked-panel {
            background: var(--white);
            border: 1px solid var(--border);
            text-align: center;
            padding: 55px 25px;
            margin-bottom: 35px;
        }

        .locked-symbol {
            width: 105px;
            height: 105px;
            background: var(--light-blue);
            color: var(--navy);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 43px;
            margin: 0 auto 25px;
        }

        .locked-panel h3 {
            color: var(--navy);
            font-weight: 600;
            margin-bottom: 15px;
        }

        .locked-panel p {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.8;
            max-width: 480px;
            margin: 0 auto 25px;
        }

        /* SAVED CREATIONS */

        .creation-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 2px;
            height: 100%;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .creation-media {
            position: relative;
            height: 230px;
            background: var(--light-blue);
            color: var(--navy);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .creation-media img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .creation-media > i {
            font-size: 75px;
        }

        .creation-tag {
            position: absolute;
            top: 15px;
            left: 15px;
            background: var(--cream);
            color: var(--navy);
            padding: 8px 12px;
            font-size: 10px;
            letter-spacing: 1px;
        }

        .creation-body {
            padding: 24px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .creation-name {
            color: var(--navy);
            font-size: 23px;
            font-weight: 600;
            margin-bottom: 12px;
            overflow-wrap: anywhere;
        }

        .creation-description {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
            margin-bottom: 20px;
            overflow-wrap: anywhere;
        }

        .creation-ingredients {
            margin-top: auto;
            border-top: 1px solid var(--border);
        }

        .empty-state {
            background: var(--white);
            border: 1px solid var(--border);
            text-align: center;
            padding: 50px 20px;
        }

        .empty-state i {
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
            margin-bottom: 0;
        }

        /* INFORMATION PANEL */

        .information-panel {
            display: flex;
            align-items: flex-start;
            gap: 18px;
            background: var(--soft-cream);
            border: 1px solid var(--border);
            padding: 25px;
            margin-top: 30px;
        }

        .information-panel > i {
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
            margin: 0;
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
            .signature-banner {
                grid-template-columns: 1fr;
            }

            .banner-image {
                min-height: 220px;
            }

            .banner-content {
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

            .studio-panel,
            .unlock-panel {
                padding: 20px;
            }

            .milestone-row {
                gap: 6px;
            }

            .milestone {
                font-size: 10px;
                padding: 12px 5px;
            }
        }
    </style>
</head>

<body>

@php
    $requiredChallenges = 3;

    $unlockProgress = min(
        $requiredChallenges,
        max(0, $completedChallenges)
    );

    $unlockPercentage = round(
        ($unlockProgress / $requiredChallenges) * 100
    );

    $remainingChallenges = max(
        0,
        $requiredChallenges - $completedChallenges
    );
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

        <a href="{{ route('customer.badges.index') }}">
            <i class="bi bi-award"></i>
            My Badges
        </a>

        <a href="{{ route('customer.leaderboard.index') }}">
            <i class="bi bi-bar-chart-line"></i>
            Leaderboard
        </a>

        <div class="nav-category">YOUR EXPERIENCE</div>

        <a href="{{ route('customer.signature.index') }}"
           class="active"
           aria-current="page">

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
                <h4>My Signature Creation</h4>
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

        <!-- SIGNATURE BANNER -->

        <section class="signature-banner">

            <div class="banner-content">

                <div class="eyebrow">
                    THE ZUS SIGNATURE STUDIO
                </div>

                <h1>Your coffee.<br>Your signature.</h1>

                <p>
                    Every great coffee begins with an idea.
                    Discover your creativity, experiment with
                    your favourite flavours and create a drink
                    that is uniquely yours.
                </p>

            </div>

            <div class="banner-image"
                 role="img"
                 aria-label="ZUS Coffee promotional image">
            </div>

        </section>

        <!-- UNLOCK PROGRESS -->

        <section class="unlock-panel">

            <div class="unlock-header">

                <div class="d-flex align-items-center gap-3">

                    <div class="unlock-icon">
                        <i class="bi bi-cup-hot"></i>
                    </div>

                    <div>
                        <h2 class="unlock-title">
                            Unlock your Signature Studio
                        </h2>

                        <p class="unlock-description">
                            Complete 3 challenges to unlock this exclusive feature.
                        </p>
                    </div>

                </div>

                @if($isUnlocked)

                    <span class="status-label status-unlocked">
                        <i class="bi bi-unlock"></i>
                        Studio Unlocked
                    </span>

                @else

                    <span class="status-label status-locked">
                        <i class="bi bi-lock"></i>
                        Studio Locked
                    </span>

                @endif

            </div>

            <div class="progress unlock-progress {{ $isUnlocked ? 'completed' : '' }}"
                 role="progressbar"
                 aria-label="Signature Studio unlock progress"
                 aria-valuenow="{{ $unlockPercentage }}"
                 aria-valuemin="0"
                 aria-valuemax="100">

                <div class="progress-bar"
                     style="width: {{ $unlockPercentage }}%">
                </div>

            </div>

            <div class="progress-caption">

                <span>
                    {{ $unlockProgress }} / 3 challenges completed
                </span>

                <strong>
                    {{ $unlockPercentage }}%
                </strong>

            </div>

            <div class="milestone-row">

                @for($step = 1; $step <= 3; $step++)

                    <div class="milestone {{ $unlockProgress >= $step ? 'complete' : '' }}">

                        <i class="bi {{ $unlockProgress >= $step ? 'bi-check-circle-fill' : 'bi-circle' }}"></i>

                        Challenge {{ $step }}

                    </div>

                @endfor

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

                <strong>Please check the following:</strong>

                <ul class="mb-0 mt-2">

                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach

                </ul>

            </div>

        @endif

        <!-- SIGNATURE CREATION FORM -->

        @if($isUnlocked)

            <section class="studio-panel">

                <div class="section-eyebrow">
                    YOUR PERSONAL COFFEE STUDIO
                </div>

                <h2 class="section-title">
                    Create your masterpiece.
                </h2>

                <p class="section-description">
                    Choose your favourite ingredients,
                    personalise your recipe and give your
                    signature drink its own identity.
                </p>

                <div class="row g-4">

                    <div class="col-xl-7">

                        <form method="POST"
                              action="{{ route('customer.signature.store') }}"
                              enctype="multipart/form-data"
                              id="signatureForm">

                            @csrf

                            <!-- STEP 1 -->

                            <div class="form-section">

                                <h3 class="form-section-title">
                                    <span class="step-number">01</span>
                                    Name your creation
                                </h3>

                                <div class="mb-3">

                                    <label for="drink_name" class="form-label">
                                        Drink Name
                                        <span class="required-mark">*</span>
                                    </label>

                                    <input type="text"
                                           id="drink_name"
                                           name="drink_name"
                                           class="form-control"
                                           value="{{ old('drink_name') }}"
                                           placeholder="e.g. Vanilla Cloud Latte"
                                           maxlength="255"
                                           required>

                                </div>

                                <div>

                                    <label for="description" class="form-label">
                                        Drink Description
                                    </label>

                                    <textarea id="description"
                                              name="description"
                                              class="form-control"
                                              rows="3"
                                              maxlength="1000"
                                              placeholder="Tell us what makes your drink special...">{{ old('description') }}</textarea>

                                    <div class="field-help">
                                        Optional. Maximum 1,000 characters.
                                    </div>

                                </div>

                            </div>

                            <!-- STEP 2 -->

                            <div class="form-section">

                                <h3 class="form-section-title">
                                    <span class="step-number">02</span>
                                    Build your recipe
                                </h3>

                                <div class="row g-3">

                                    <div class="col-md-6">

                                        <label for="base_drink" class="form-label">
                                            Base Drink
                                            <span class="required-mark">*</span>
                                        </label>

                                        <select id="base_drink"
                                                name="base_drink"
                                                class="form-select"
                                                required>

                                            <option value="">
                                                Select your base drink
                                            </option>

                                            @foreach(['Americano', 'Latte', 'Spanish Latte', 'Mocha', 'Cappuccino', 'Chocolate'] as $drink)

                                                <option value="{{ $drink }}"
                                                    {{ old('base_drink') == $drink ? 'selected' : '' }}>

                                                    {{ $drink }}

                                                </option>

                                            @endforeach

                                        </select>

                                    </div>

                                    <div class="col-md-6">

                                        <label for="syrup" class="form-label">
                                            Syrup
                                        </label>

                                        <select id="syrup"
                                                name="syrup"
                                                class="form-select">

                                            <option value="">No syrup</option>

                                            @foreach(['Vanilla', 'Caramel', 'Hazelnut', 'Brown Sugar', 'Butterscotch'] as $syrup)

                                                <option value="{{ $syrup }}"
                                                    {{ old('syrup') == $syrup ? 'selected' : '' }}>

                                                    {{ $syrup }}

                                                </option>

                                            @endforeach

                                        </select>

                                    </div>

                                    <div class="col-md-6">

                                        <label for="milk_option" class="form-label">
                                            Milk Option
                                        </label>

                                        <select id="milk_option"
                                                name="milk_option"
                                                class="form-select">

                                            <option value="">Regular Milk</option>

                                            @foreach(['Oat Milk', 'Almond Milk', 'Soy Milk', 'Skimmed Milk', 'No Milk'] as $milk)

                                                <option value="{{ $milk }}"
                                                    {{ old('milk_option') == $milk ? 'selected' : '' }}>

                                                    {{ $milk }}

                                                </option>

                                            @endforeach

                                        </select>

                                    </div>

                                    <div class="col-md-6">

                                        <label for="topping" class="form-label">
                                            Topping
                                        </label>

                                        <select id="topping"
                                                name="topping"
                                                class="form-select">

                                            <option value="">No topping</option>

                                            @foreach(['Whipped Cream', 'Chocolate Chips', 'Chocolate Drizzle', 'Caramel Drizzle', 'Coffee Jelly'] as $topping)

                                                <option value="{{ $topping }}"
                                                    {{ old('topping') == $topping ? 'selected' : '' }}>

                                                    {{ $topping }}

                                                </option>

                                            @endforeach

                                        </select>

                                    </div>

                                </div>

                            </div>

                            <!-- STEP 3 -->

                            <div class="form-section">

                                <h3 class="form-section-title">
                                    <span class="step-number">03</span>
                                    Give it a visual identity
                                </h3>

                                <label for="image" class="form-label">
                                    Upload Drink Image
                                </label>

                                <input type="file"
                                       id="image"
                                       name="image"
                                       class="form-control"
                                       accept="image/*">

                                <div class="field-help">
                                    Optional. Maximum file size: 5MB.
                                </div>

                                <div id="imageFeedback"
                                     class="field-help text-danger"
                                     role="alert">
                                </div>

                            </div>

                            <div class="save-area">

                                <button type="submit" class="btn-navy">

                                    <i class="bi bi-plus-circle"></i>

                                    Save My Signature Drink

                                </button>

                                <p class="field-help mb-0">
                                    Your recipe will be saved to your personal collection.
                                </p>

                            </div>

                        </form>

                    </div>

                    <!-- LIVE DRINK PREVIEW -->

                    <div class="col-xl-5">

                        <aside class="preview-panel">

                            <div class="section-eyebrow">
                                YOUR LIVE PREVIEW
                            </div>

                            <div class="preview-visual">

                                <i id="previewIcon"
                                   class="bi bi-cup-hot">
                                </i>

                                <img id="previewImage"
                                     alt="Your selected drink image"
                                     hidden>

                            </div>

                            <h3 class="preview-name" id="previewName">
                                Your Signature Drink
                            </h3>

                            <p class="preview-description"
                               id="previewDescription">

                                Your personalised coffee creation.

                            </p>

                            <div class="ingredient-row">

                                <span class="ingredient-label">
                                    Base Drink
                                </span>

                                <span class="ingredient-value"
                                      id="previewBase">

                                    Not selected

                                </span>

                            </div>

                            <div class="ingredient-row">

                                <span class="ingredient-label">
                                    Syrup
                                </span>

                                <span class="ingredient-value"
                                      id="previewSyrup">

                                    None

                                </span>

                            </div>

                            <div class="ingredient-row">

                                <span class="ingredient-label">
                                    Milk
                                </span>

                                <span class="ingredient-value"
                                      id="previewMilk">

                                    Regular Milk

                                </span>

                            </div>

                            <div class="ingredient-row">

                                <span class="ingredient-label">
                                    Topping
                                </span>

                                <span class="ingredient-value"
                                      id="previewTopping">

                                    None

                                </span>

                            </div>

                        </aside>

                    </div>

                </div>

            </section>

        @else

            <!-- LOCKED STATE -->

            <section class="locked-panel">

                <div class="locked-symbol">
                    <i class="bi bi-lock"></i>
                </div>

                <div class="section-eyebrow">
                    AN EXCLUSIVE ACHIEVEMENT
                </div>

                <h3>Your Signature Studio awaits.</h3>

                <p>

                    @if($remainingChallenges > 0)

                        Complete {{ $remainingChallenges }} more
                        {{ $remainingChallenges === 1 ? 'challenge' : 'challenges' }}
                        to unlock your personal drink creation feature.

                    @else

                        Your challenge requirement has been reached.
                        The Signature Studio is not currently unlocked.

                    @endif

                    Keep exploring your ZUS Coffee journey.

                </p>

                <a href="{{ route('customer.challenges.index') }}"
                   class="btn-navy">

                    <i class="bi bi-trophy"></i>

                    Explore Challenges

                    <i class="bi bi-arrow-right"></i>

                </a>

            </section>

        @endif

        <!-- SAVED CREATIONS -->

        <section class="mt-5">

            <div class="section-eyebrow">
                YOUR PERSONAL COLLECTION
            </div>

            <h2 class="section-title">
                My saved creations.
            </h2>

            <p class="section-description">
                Discover the personalised recipes you have created
                throughout your coffee journey.
            </p>

            <div class="row g-3">

                @forelse($creations as $creation)

                    <div class="col-md-6 col-xxl-4">

                        <article class="creation-card">

                            <div class="creation-media">

                                @if($creation->image)

                                    <img src="{{ asset('storage/' . $creation->image) }}"
                                         alt="{{ $creation->drink_name }}"
                                         loading="lazy">

                                @else

                                    <i class="bi bi-cup-hot"></i>

                                @endif

                                <span class="creation-tag">
                                    MY SIGNATURE
                                </span>

                            </div>

                            <div class="creation-body">

                                <h3 class="creation-name">
                                    {{ $creation->drink_name }}
                                </h3>

                                <p class="creation-description">

                                    {{ $creation->description ?: 'No description provided.' }}

                                </p>

                                <div class="creation-ingredients">

                                    <div class="ingredient-row">

                                        <span class="ingredient-label">
                                            Base Drink
                                        </span>

                                        <span class="ingredient-value">
                                            {{ $creation->base_drink }}
                                        </span>

                                    </div>

                                    <div class="ingredient-row">

                                        <span class="ingredient-label">
                                            Syrup
                                        </span>

                                        <span class="ingredient-value">
                                            {{ $creation->syrup ?: 'None' }}
                                        </span>

                                    </div>

                                    <div class="ingredient-row">

                                        <span class="ingredient-label">
                                            Milk
                                        </span>

                                        <span class="ingredient-value">
                                            {{ $creation->milk_option ?: 'Regular Milk' }}
                                        </span>

                                    </div>

                                    <div class="ingredient-row">

                                        <span class="ingredient-label">
                                            Topping
                                        </span>

                                        <span class="ingredient-value">
                                            {{ $creation->topping ?: 'None' }}
                                        </span>

                                    </div>

                                </div>

                            </div>

                        </article>

                    </div>

                @empty

                    <div class="col-12">

                        <div class="empty-state">

                            <i class="bi bi-cup-hot"></i>

                            <h5>No Saved Creations Yet</h5>

                            <p>
                                Your personalised drinks will appear here
                                after you create them.
                            </p>

                        </div>

                    </div>

                @endforelse

            </div>

        </section>

        <!-- INFORMATION PANEL -->

        <section class="information-panel">

            <i class="bi bi-info-circle"></i>

            <div>

                <h6>Made by you, inspired by coffee.</h6>

                <p>
                    Signature Creation is a gamification feature
                    that allows customers to design and save personal
                    drink recipes. Saved creations are conceptual
                    recipes and do not represent actual orders
                    or official ZUS Coffee menu products.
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

<!-- LIVE PREVIEW SCRIPT -->

@if($isUnlocked)

<script>

    const signatureForm = document.getElementById('signatureForm');

    const drinkName = document.getElementById('drink_name');
    const description = document.getElementById('description');
    const baseDrink = document.getElementById('base_drink');
    const syrup = document.getElementById('syrup');
    const milk = document.getElementById('milk_option');
    const topping = document.getElementById('topping');
    const imageInput = document.getElementById('image');

    const previewImage = document.getElementById('previewImage');
    const previewIcon = document.getElementById('previewIcon');
    const imageFeedback = document.getElementById('imageFeedback');

    let previewUrl = null;

    function updatePreview() {

        document.getElementById('previewName').textContent =
            drinkName.value.trim() || 'Your Signature Drink';

        document.getElementById('previewDescription').textContent =
            description.value.trim() || 'Your personalised coffee creation.';

        document.getElementById('previewBase').textContent =
            baseDrink.value || 'Not selected';

        document.getElementById('previewSyrup').textContent =
            syrup.value || 'None';

        document.getElementById('previewMilk').textContent =
            milk.value || 'Regular Milk';

        document.getElementById('previewTopping').textContent =
            topping.value || 'None';

    }

    signatureForm.addEventListener('input', updatePreview);
    signatureForm.addEventListener('change', updatePreview);

    function resetImagePreview() {

        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
            previewUrl = null;
        }

        previewImage.hidden = true;
        previewImage.removeAttribute('src');
        previewIcon.hidden = false;

    }

    imageInput.addEventListener('change', function () {

        resetImagePreview();

        imageFeedback.textContent = '';

        const file = this.files[0];

        if (!file) {
            return;
        }

        if (!file.type.startsWith('image/')) {

            imageFeedback.textContent =
                'Please select a valid image file.';

            this.value = '';

            return;
        }

        if (file.size > 5 * 1024 * 1024) {

            imageFeedback.textContent =
                'The image must not exceed 5MB.';

            this.value = '';

            return;
        }

        previewUrl = URL.createObjectURL(file);

        previewImage.src = previewUrl;
        previewImage.hidden = false;
        previewIcon.hidden = true;

    });

    previewImage.addEventListener('error', function () {

        resetImagePreview();

        imageInput.value = '';

        imageFeedback.textContent =
            'This image could not be previewed. Please select another image.';

    });

    updatePreview();

</script>

@endif

</body>
</html>
