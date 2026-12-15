<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register | ZUS Coffee Integrated Management System</title>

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
            --soft-cream: #F0EFE9;
            --white: #FFFFFF;
            --muted: #68717C;
            --border: #DADDDC;
        }

        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            background: var(--cream) !important;
            color: var(--navy) !important;
            font-family: 'DM Sans', Arial, sans-serif !important;
            display: flex;
            flex-direction: column;
            -webkit-font-smoothing: antialiased;
        }

        /* Navigation */

        .main-navigation {
            background: var(--cream);
            border-bottom: 1px solid var(--border);
            padding: 18px 0;
        }

        .brand-logo {
            width: 100px;
            height: 100px;
            object-fit: contain;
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

        .home-link {
            color: var(--navy);
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .home-link:hover {
            color: var(--muted);
        }

        /* Main Layout */

        .register-main {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 55px 25px;
        }

        .register-container {
            width: 100%;
            max-width: 1080px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: var(--cream);
            border: 1px solid var(--border);
            overflow: hidden;
        }

        /* Brand Panel */

        .register-brand {
            background: var(--navy);
            color: var(--cream);
            padding: 65px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .brand-eyebrow {
            color: #D5DDEB;
            font-size: 11px;
            font-weight: 500;
            letter-spacing: 2px;
            margin-bottom: 25px;
        }

        .register-brand h1 {
            color: var(--cream);
            font-size: clamp(32px, 4vw, 46px);
            font-weight: 600;
            line-height: 1.2;
            letter-spacing: -1.5px;
            margin-bottom: 24px;
        }

        .brand-description {
            color: #D5DDEB;
            font-size: 14px;
            font-weight: 400;
            line-height: 1.9;
            margin-bottom: 30px;
        }

        .brand-divider {
            border-top: 1px solid rgba(255,255,255,0.25);
            margin-bottom: 28px;
        }

        .brand-feature {
            display: flex;
            align-items: flex-start;
            gap: 18px;
            margin-bottom: 25px;
        }

        .brand-feature i {
            color: var(--cream);
            font-size: 25px;
            width: 30px;
            flex-shrink: 0;
        }

        .brand-feature h5 {
            color: var(--cream);
            font-size: 15px;
            font-weight: 500;
            margin-bottom: 6px;
        }

        .brand-feature p {
            color: #D5DDEB;
            font-size: 12px;
            line-height: 1.7;
            margin: 0;
        }

        /* Registration Form */

        .register-form {
            background: var(--cream);
            padding: 55px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-eyebrow {
            color: var(--muted);
            font-size: 11px;
            font-weight: 500;
            letter-spacing: 2px;
            margin-bottom: 16px;
        }

        .register-form h2 {
            color: var(--navy);
            font-size: 36px;
            font-weight: 600;
            letter-spacing: -1.2px;
            margin-bottom: 12px;
        }

        .subtitle {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.8;
            margin-bottom: 28px;
        }

        .form-label {
            color: var(--navy);
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 9px;
        }

        .register-form .form-control {
            min-height: 50px;
            background: var(--white);
            color: var(--navy);
            border: 1px solid var(--border);
            border-radius: 2px !important;
            padding: 13px 16px;
            font-size: 14px;
            font-weight: 400;
        }

        .register-form .form-control::placeholder {
            color: #8B929A;
        }

        .register-form .form-control:focus {
            border-color: var(--navy) !important;
            box-shadow: 0 0 0 3px rgba(0,32,91,0.08) !important;
        }

        .password-hint {
            color: var(--muted);
            font-size: 11px;
            line-height: 1.6;
            margin-top: 8px;
        }

        /* Password Visibility */

        .password-wrapper {
            position: relative;
        }

        .password-wrapper .form-control {
            padding-right: 50px;
        }

        .password-toggle {
            position: absolute;
            top: 50%;
            right: 15px;
            transform: translateY(-50%);
            background: transparent;
            border: none;
            color: var(--muted);
            font-size: 18px;
            padding: 4px;
            cursor: pointer;
        }

        .password-toggle:hover {
            color: var(--navy);
        }

        /* Register Button */

        .btn-register {
            width: 100%;
            background: var(--navy);
            color: var(--cream);
            border: 1px solid var(--navy);
            border-radius: 2px !important;
            padding: 15px 20px;
            font-size: 14px;
            font-weight: 500;
            margin-top: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            transition: all 0.2s ease;
        }

        .btn-register:hover {
            background: var(--dark-navy);
            border-color: var(--dark-navy);
            color: var(--cream);
        }

        /* Login Section */

        .login-section {
            text-align: center;
            margin-top: 28px;
            padding-top: 25px;
            border-top: 1px solid var(--border);
        }

        .login-section p {
            color: var(--muted);
            font-size: 13px;
            margin-bottom: 10px;
        }

        .login-link {
            color: var(--navy);
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
        }

        .login-link:hover {
            text-decoration: underline;
            color: var(--navy);
        }

        .account-note {
            color: var(--muted);
            font-size: 11px;
            line-height: 1.8;
            margin-top: 18px;
            text-align: center;
        }

        /* Validation */

        .alert {
            border-radius: 2px !important;
            font-size: 13px;
            line-height: 1.7;
        }

        /* Footer */

        .register-footer {
            background: var(--cream);
            border-top: 1px solid var(--border);
            padding: 24px 15px;
            text-align: center;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.9;
        }

        /* Responsive Design */

        @media (max-width: 991px) {

            .register-brand,
            .register-form {
                padding: 45px 35px;
            }

        }

        @media (max-width: 768px) {

            .main-navigation {
                padding: 12px 0;
            }

            .brand-logo {
                width: 75px;
                height: 75px;
            }

            .brand-wordmark {
                font-size: 23px;
            }

            .brand-label {
                font-size: 8px;
                letter-spacing: 0.8px;
            }

            .register-main {
                padding: 30px 15px;
            }

            .register-container {
                grid-template-columns: 1fr;
            }

            .register-brand {
                padding: 40px 30px;
            }

            .register-brand h1 {
                font-size: 32px;
            }

            .register-form {
                padding: 40px 30px;
            }

            .register-form h2 {
                font-size: 30px;
            }

        }

    </style>

</head>

<body>

<!-- NAVIGATION -->

<nav class="main-navigation">

    <div class="container">

        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">

            <a href="{{ url('/') }}"
               class="d-flex align-items-center gap-3 text-decoration-none">

                <img src="{{ asset('images/zus-logo.png') }}"
                     alt="ZUS Coffee Logo"
                     class="brand-logo">

                <div>

                    <div class="brand-wordmark">
                        ZUS COFFEE
                    </div>

                    <div class="brand-label">
                        INTEGRATED MANAGEMENT SYSTEM
                    </div>

                </div>

            </a>

            <a href="{{ url('/') }}" class="home-link">

                <i class="bi bi-arrow-left"></i>

                Back to Homepage

            </a>

        </div>

    </div>

</nav>

<!-- REGISTRATION CONTENT -->

<main class="register-main">

    <div class="register-container">

        <!-- LEFT BRAND PANEL -->

        <div class="register-brand">

            <div class="brand-eyebrow">
                CONNECT. ENGAGE. REWARD.
            </div>

            <h1>
                Make every coffee count.
            </h1>

            <p class="brand-description">

                Join our coffee community and discover
                a more rewarding coffee experience.

                Complete challenges, collect points
                and unlock exclusive rewards with ZUS Coffee.

            </p>

            <div class="brand-divider"></div>

            <div class="brand-feature">

                <i class="bi bi-cup-hot"></i>

                <div>

                    <h5>Earn loyalty points</h5>

                    <p>
                        Collect points with every recorded coffee purchase.
                    </p>

                </div>

            </div>

            <div class="brand-feature">

                <i class="bi bi-trophy"></i>

                <div>

                    <h5>Complete challenges</h5>

                    <p>
                        Participate in challenges and unlock achievement badges.
                    </p>

                </div>

            </div>

            <div class="brand-feature">

                <i class="bi bi-gift"></i>

                <div>

                    <h5>Redeem rewards</h5>

                    <p>
                        Exchange your collected points for available rewards.
                    </p>

                </div>

            </div>

            <div class="brand-feature">

                <i class="bi bi-stars"></i>

                <div>

                    <h5>Create your signature drink</h5>

                    <p>
                        Unlock the signature creation feature
                        by completing challenges.
                    </p>

                </div>

            </div>

        </div>

        <!-- RIGHT REGISTRATION PANEL -->

        <div class="register-form">

            <div class="form-eyebrow">
                JOIN OUR COMMUNITY
            </div>

            <h2>
                Create an account.
            </h2>

            <p class="subtitle">
                Enter your details to begin your coffee journey.
            </p>

            <!-- VALIDATION ERRORS -->

            @if ($errors->any())

                <div class="alert alert-danger" role="alert">

                    @foreach ($errors->all() as $error)

                        <div>
                            {{ $error }}
                        </div>

                    @endforeach

                </div>

            @endif

            <!-- REGISTRATION FORM -->

            <form action="{{ url('/register') }}" method="POST">

                @csrf

                <!-- FULL NAME -->

                <div class="mb-3">

                    <label for="name" class="form-label">
                        Full name
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        class="form-control"
                        placeholder="Enter your full name"
                        value="{{ old('name') }}"
                        autocomplete="name"
                        required
                    >

                </div>

                <!-- EMAIL -->

                <div class="mb-3">

                    <label for="email" class="form-label">
                        Email address
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-control"
                        placeholder="Enter your email"
                        value="{{ old('email') }}"
                        autocomplete="email"
                        required
                    >

                </div>

                <!-- PASSWORD -->

                <div class="mb-3">

                    <label for="password" class="form-label">
                        Password
                    </label>

                    <div class="password-wrapper">

                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control"
                            placeholder="Create a password"
                            autocomplete="new-password"
                            aria-describedby="passwordHint"
                            required
                        >

                        <button
                            type="button"
                            class="password-toggle"
                            aria-label="Show password"
                            aria-pressed="false"
                            onclick="togglePassword('password', this)"
                        >

                            <i class="bi bi-eye"></i>

                        </button>

                    </div>

                    <div class="password-hint" id="passwordHint">
                        Your password must contain at least 8 characters.
                    </div>

                </div>

                <!-- CONFIRM PASSWORD -->

                <div class="mb-3">

                    <label for="password_confirmation" class="form-label">
                        Confirm password
                    </label>

                    <div class="password-wrapper">

                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            class="form-control"
                            placeholder="Re-enter your password"
                            autocomplete="new-password"
                            required
                        >

                        <button
                            type="button"
                            class="password-toggle"
                            aria-label="Show password confirmation"
                            aria-pressed="false"
                            onclick="togglePassword('password_confirmation', this)"
                        >

                            <i class="bi bi-eye"></i>

                        </button>

                    </div>

                </div>

                <!-- REGISTER BUTTON -->

                <button type="submit" class="btn-register">

                    Create Account

                    <i class="bi bi-arrow-right"></i>

                </button>

            </form>

            <!-- LOGIN LINK -->

            <div class="login-section">

                <p>

                    Already have an account?

                    <a href="{{ url('/login') }}"
                       class="login-link">

                        Sign In

                    </a>

                </p>

            </div>

            <div class="account-note">

                Public registration is available for customer accounts only.

                Branch managers and administrators must use
                accounts assigned by the system administrator.

            </div>

        </div>

    </div>

</main>

<!-- FOOTER -->

<footer class="register-footer">

    <div>

        &copy; {{ date('Y') }}
        ZUS Coffee Integrated Management System.

    </div>

    <div>

        Academic prototype developed for educational purposes.
        Not officially affiliated with ZUS Coffee.

    </div>

</footer>

<!-- PASSWORD VISIBILITY SCRIPT -->

<script>

    function togglePassword(inputId, button) {

        const input = document.getElementById(inputId);
        const icon = button.querySelector('i');

        const fieldName = inputId === 'password_confirmation'
            ? 'password confirmation'
            : 'password';

        if (input.type === 'password') {

            input.type = 'text';

            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');

            button.setAttribute('aria-label', 'Hide ' + fieldName);
            button.setAttribute('aria-pressed', 'true');

        } else {

            input.type = 'password';

            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');

            button.setAttribute('aria-label', 'Show ' + fieldName);
            button.setAttribute('aria-pressed', 'false');

        }

    }

</script>

</body>
</html>
