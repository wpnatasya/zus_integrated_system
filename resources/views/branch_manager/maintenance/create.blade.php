<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Submit Maintenance Report | ZUS Coffee</title>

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

        /* BANNER */

        .maintenance-banner {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            background: var(--navy);
            color: var(--cream);
            border-radius: 2px;
            overflow: hidden;
            margin-bottom: 30px;
        }

        .banner-content {
            padding: 40px;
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
            margin-bottom: 0;
        }

        .banner-visual {
            background: var(--dark-navy);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 35px;
        }

        .banner-visual i {
            font-size: 80px;
            color: var(--cream);
            margin-bottom: 20px;
        }

        .banner-visual span {
            color: #D5DDEB;
            font-size: 11px;
            letter-spacing: 2px;
            text-align: center;
        }

        /* FORM LAYOUT */

        .form-panel,
        .guide-panel {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 2px;
            padding: 30px;
        }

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
            line-height: 1.8;
            margin-bottom: 25px;
        }

        .form-section {
            padding: 25px 0;
            border-top: 1px solid var(--border);
        }

        .form-section-heading {
            display: flex;
            align-items: center;
            gap: 13px;
            margin-bottom: 22px;
        }

        .step-number {
            width: 38px;
            height: 38px;
            background: var(--navy);
            color: var(--cream);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            flex-shrink: 0;
        }

        .form-section-heading h5 {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 4px;
        }

        .form-section-heading p {
            color: var(--muted);
            font-size: 12px;
            margin: 0;
        }

        .form-label {
            color: var(--navy);
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 9px;
        }

        .required-mark {
            color: #A33B3B;
        }

        .optional-label {
            color: var(--muted);
            font-size: 11px;
            font-weight: 400;
        }

        .form-control,
        .form-select {
            border: 1px solid var(--border) !important;
            border-radius: 2px !important;
            min-height: 46px;
            font-size: 13px;
            color: var(--navy);
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--navy) !important;
            box-shadow: 0 0 0 3px rgba(0,32,91,0.08);
        }

        textarea.form-control {
            resize: vertical;
            min-height: 145px;
        }

        .form-text {
            color: var(--muted);
            font-size: 11px;
            line-height: 1.7;
        }

        .field-error {
            color: #A33B3B;
            font-size: 12px;
            margin-top: 7px;
        }

        /* PRIORITY INDICATOR */

        .priority-preview {
            padding: 16px;
            margin-top: 12px;
            border-left: 3px solid var(--border);
            background: var(--soft-cream);
        }

        .priority-preview.low {
            background: #E6F2E9;
            border-color: #28734A;
            color: #28734A;
        }

        .priority-preview.medium {
            background: #FFF3D6;
            border-color: #926300;
            color: #926300;
        }

        .priority-preview.high {
            background: #FCE9E7;
            border-color: #A33B3B;
            color: #A33B3B;
        }

        .priority-preview.urgent {
            background: #F9DEDA;
            border-color: #8B2525;
            color: #8B2525;
        }

        .priority-preview strong {
            display: block;
            font-size: 13px;
            margin-bottom: 6px;
        }

        .priority-preview p {
            font-size: 12px;
            line-height: 1.7;
            margin: 0;
        }

        /* PHOTO UPLOAD */

        .upload-area {
            border: 1px dashed #A5B9D4;
            background: var(--cream);
            padding: 22px;
        }

        .upload-icon {
            font-size: 30px;
            color: var(--navy);
            margin-bottom: 10px;
        }

        .upload-area h6 {
            font-size: 14px;
            font-weight: 600;
        }

        .upload-area p {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.7;
        }

        .image-preview {
            margin-top: 18px;
            padding: 15px;
            border: 1px solid var(--border);
            background: var(--white);
        }

        .image-preview img {
            width: 100%;
            max-height: 300px;
            object-fit: contain;
            background: var(--soft-cream);
        }

        .image-preview-name {
            color: var(--muted);
            font-size: 12px;
            overflow-wrap: anywhere;
        }

        /* BUTTONS */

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

        .form-actions {
            display: flex;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 12px;
            padding-top: 25px;
            border-top: 1px solid var(--border);
        }

        /* SUBMISSION GUIDE */

        .guide-panel {
            padding: 25px;
            margin-bottom: 20px;
        }

        .guide-panel h5 {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 15px;
        }

        .guide-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-top: 22px;
        }

        .guide-icon {
            width: 38px;
            height: 38px;
            background: var(--light-blue);
            color: var(--navy);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }

        .guide-item h6 {
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 7px;
        }

        .guide-item p {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.8;
            margin-bottom: 0;
        }

        .priority-guide-item {
            border-bottom: 1px solid var(--border);
            padding: 14px 0;
        }

        .priority-guide-item:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .priority-label {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 2px;
            font-size: 11px;
            font-weight: 600;
            margin-bottom: 7px;
        }

        .priority-label.low {
            background: #E6F2E9;
            color: #28734A;
        }

        .priority-label.medium {
            background: #FFF3D6;
            color: #926300;
        }

        .priority-label.high {
            background: #FCE9E7;
            color: #A33B3B;
        }

        .priority-label.urgent {
            background: #F9DEDA;
            color: #8B2525;
        }

        .priority-guide-item p {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.7;
            margin: 0;
        }

        .notice-panel {
            background: var(--navy);
            color: var(--cream);
            padding: 25px;
        }

        .notice-panel i {
            font-size: 25px;
        }

        .notice-panel h5 {
            color: var(--cream);
            font-size: 16px;
            margin: 15px 0 10px;
        }

        .notice-panel p {
            color: #D5DDEB;
            font-size: 12px;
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
            .maintenance-banner {
                grid-template-columns: 1fr;
            }

            .banner-content,
            .banner-visual {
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

            .form-panel,
            .guide-panel {
                padding: 20px;
            }

            .form-actions a,
            .form-actions button {
                width: 100%;
            }
        }
    </style>
</head>

<body>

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

        <a href="{{ route('branch-manager.maintenance.create') }}"
           class="active"
           aria-current="page">

            <i class="bi bi-plus-circle"></i>
            Submit Maintenance

        </a>

        <a href="{{ route('branch-manager.maintenance.index') }}">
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
                <h4>Submit Maintenance</h4>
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

        <!-- BANNER -->

        <section class="maintenance-banner">

            <div class="banner-content">

                <div class="eyebrow">
                    OUTLET MAINTENANCE MANAGEMENT
                </div>

                <h1>Better outlets start here.</h1>

                <p>
                    Report equipment problems, outlet damage
                    and operational issues to your administrator.
                    Provide accurate information to support
                    efficient maintenance management.
                </p>

            </div>

            <div class="banner-visual">

                <i class="bi bi-clipboard-plus"></i>

                <span>REPORT. REVIEW. RESOLVE.</span>

            </div>

        </section>

        <!-- VALIDATION MESSAGES -->

        @if($errors->any())

            <div class="alert alert-danger" role="alert">

                <strong>

                    <i class="bi bi-exclamation-circle me-2"></i>

                    Please correct the following errors:

                </strong>

                <ul class="mb-0 mt-2">

                    @foreach($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif

        @if(session('error'))

            <div class="alert alert-danger" role="alert">

                {{ session('error') }}

            </div>

        @endif

        @if(session('success'))

            <div class="alert alert-success" role="alert">

                {{ session('success') }}

            </div>

        @endif

        <div class="row g-4">

            <!-- MAINTENANCE FORM -->

            <div class="col-xl-8">

                <section class="form-panel">

                    <div class="section-eyebrow">
                        NEW MAINTENANCE REQUEST
                    </div>

                    <h2 class="section-title">
                        Tell us what needs attention.
                    </h2>

                    <p class="section-description">

                        Complete the information below.
                        Fields marked with
                        <span class="required-mark">*</span>
                        are required.

                    </p>

                    <form method="POST"
                          action="{{ route('branch-manager.maintenance.store') }}"
                          enctype="multipart/form-data">

                        @csrf

                        <!-- SECTION 1 -->

                        <div class="form-section">

                            <div class="form-section-heading">

                                <div class="step-number">01</div>

                                <div>

                                    <h5>Issue Information</h5>

                                    <p>
                                        Identify and describe the maintenance issue.
                                    </p>

                                </div>

                            </div>

                            <div class="mb-4">

                                <label for="category_id" class="form-label">

                                    Maintenance Category

                                    <span class="required-mark">*</span>

                                </label>

                                <select name="category_id"
                                        id="category_id"
                                        class="form-select"
                                        required>

                                    <option value="">
                                        Select a category
                                    </option>

                                    @foreach($categories as $category)

                                        <option value="{{ $category->id }}"
                                            {{ old('category_id') == $category->id ? 'selected' : '' }}>

                                            {{ $category->category_name }}

                                        </option>

                                    @endforeach

                                </select>

                                <div class="form-text">
                                    Select the category that best describes the issue.
                                </div>

                                @error('category_id')

                                    <div class="field-error">
                                        {{ $message }}
                                    </div>

                                @enderror

                            </div>

                            <div class="mb-4">

                                <label for="title" class="form-label">

                                    Report Title

                                    <span class="required-mark">*</span>

                                </label>

                                <input type="text"
                                       name="title"
                                       id="title"
                                       class="form-control"
                                       value="{{ old('title') }}"
                                       placeholder="e.g. Coffee machine not functioning"
                                       required>

                                <div class="form-text">
                                    Provide a short and specific title.
                                </div>

                                @error('title')

                                    <div class="field-error">
                                        {{ $message }}
                                    </div>

                                @enderror

                            </div>

                            <div>

                                <label for="description" class="form-label">

                                    Issue Description

                                    <span class="required-mark">*</span>

                                </label>

                                <textarea name="description"
                                          id="description"
                                          class="form-control"
                                          rows="6"
                                          placeholder="Describe the problem, affected equipment, when it started and how it affects outlet operations..."
                                          required>{{ old('description') }}</textarea>

                                <div class="form-text">
                                    Include relevant details to help the administrator understand the issue.
                                </div>

                                @error('description')

                                    <div class="field-error">
                                        {{ $message }}
                                    </div>

                                @enderror

                            </div>

                        </div>

                        <!-- SECTION 2 -->

                        <div class="form-section">

                            <div class="form-section-heading">

                                <div class="step-number">02</div>

                                <div>

                                    <h5>Priority Assessment</h5>

                                    <p>
                                        Indicate how urgently the issue needs attention.
                                    </p>

                                </div>

                            </div>

                            <label for="priority" class="form-label">

                                Priority Level

                                <span class="required-mark">*</span>

                            </label>

                            <select name="priority"
                                    id="priority"
                                    class="form-select"
                                    required>

                                <option value="">
                                    Select priority
                                </option>

                                <option value="low"
                                    {{ old('priority') == 'low' ? 'selected' : '' }}>
                                    Low
                                </option>

                                <option value="medium"
                                    {{ old('priority', 'medium') == 'medium' ? 'selected' : '' }}>
                                    Medium
                                </option>

                                <option value="high"
                                    {{ old('priority') == 'high' ? 'selected' : '' }}>
                                    High
                                </option>

                                <option value="urgent"
                                    {{ old('priority') == 'urgent' ? 'selected' : '' }}>
                                    Urgent
                                </option>

                            </select>

                            <div id="priorityPreview"
                                 class="priority-preview"
                                 aria-live="polite">

                                <strong id="priorityTitle">
                                    Priority guidance
                                </strong>

                                <p id="priorityDescription">
                                    Select the appropriate priority level.
                                </p>

                            </div>

                            @error('priority')

                                <div class="field-error">
                                    {{ $message }}
                                </div>

                            @enderror

                        </div>

                        <!-- SECTION 3 -->

                        <div class="form-section">

                            <div class="form-section-heading">

                                <div class="step-number">03</div>

                                <div>

                                    <h5>Supporting Evidence</h5>

                                    <p>
                                        Attach a photo of the maintenance issue.
                                    </p>

                                </div>

                            </div>

                            <label for="image" class="form-label">

                                Maintenance Photo

                                <span class="optional-label">
                                    (Optional)
                                </span>

                            </label>

                            <div class="upload-area">

                                <i class="bi bi-cloud-arrow-up upload-icon"></i>

                                <h6>Upload supporting photo</h6>

                                <p>
                                    A clear photo can help the administrator
                                    assess the reported maintenance issue.
                                </p>

                                <input type="file"
                                       name="image"
                                       id="image"
                                       class="form-control"
                                       accept="image/*">

                                <div class="form-text">
                                    Accepted image formats only.
                                    Maximum file size: 5 MB.
                                </div>

                                <div id="imageError"
                                     class="field-error"
                                     role="alert"
                                     hidden>
                                </div>

                                @error('image')

                                    <div class="field-error">
                                        {{ $message }}
                                    </div>

                                @enderror

                                <div id="imagePreview"
                                     class="image-preview"
                                     hidden>

                                    <div class="d-flex align-items-center justify-content-between gap-2 mb-3">

                                        <strong class="small">
                                            Photo Preview
                                        </strong>

                                        <button type="button"
                                                id="removeImage"
                                                class="btn btn-sm btn-outline-secondary">

                                            <i class="bi bi-x-lg me-1"></i>
                                            Remove

                                        </button>

                                    </div>

                                    <img id="previewPhoto"
                                         alt="Selected maintenance photo preview">

                                    <div id="imageName"
                                         class="image-preview-name mt-2">
                                    </div>

                                </div>

                            </div>

                        </div>

                        <!-- FORM ACTIONS -->

                        <div class="form-actions">

                            <a href="{{ route('branch-manager.maintenance.index') }}"
                               class="btn-outline-navy">

                                Cancel

                            </a>

                            <button type="submit" class="btn-navy">

                                <i class="bi bi-send"></i>

                                Submit Report

                            </button>

                        </div>

                    </form>

                </section>

            </div>

            <!-- SUBMISSION GUIDE -->

            <div class="col-xl-4">

                <section class="guide-panel">

                    <div class="section-eyebrow">
                        REPORTING GUIDE
                    </div>

                    <h5>Before you submit.</h5>

                    <div class="guide-item">

                        <div class="guide-icon">
                            <i class="bi bi-card-text"></i>
                        </div>

                        <div>

                            <h6>Be specific</h6>

                            <p>
                                Clearly describe the affected equipment,
                                location and nature of the issue.
                            </p>

                        </div>

                    </div>

                    <div class="guide-item">

                        <div class="guide-icon">
                            <i class="bi bi-exclamation-triangle"></i>
                        </div>

                        <div>

                            <h6>Choose the correct priority</h6>

                            <p>
                                Consider the impact of the issue on
                                outlet operations and safety.
                            </p>

                        </div>

                    </div>

                    <div class="guide-item">

                        <div class="guide-icon">
                            <i class="bi bi-camera"></i>
                        </div>

                        <div>

                            <h6>Include supporting evidence</h6>

                            <p>
                                Upload a clear photo when available
                                and safe to capture.
                            </p>

                        </div>

                    </div>

                </section>

                <!-- PRIORITY GUIDE -->

                <section class="guide-panel">

                    <div class="section-eyebrow">
                        PRIORITY CLASSIFICATION
                    </div>

                    <h5>Understand priority levels.</h5>

                    <div class="priority-guide-item">

                        <span class="priority-label low">
                            Low
                        </span>

                        <p>
                            Minor issues that do not significantly
                            affect daily operations.
                        </p>

                    </div>

                    <div class="priority-guide-item">

                        <span class="priority-label medium">
                            Medium
                        </span>

                        <p>
                            Issues requiring attention but allowing
                            normal operations to continue.
                        </p>

                    </div>

                    <div class="priority-guide-item">

                        <span class="priority-label high">
                            High
                        </span>

                        <p>
                            Significant problems affecting equipment
                            performance or outlet operations.
                        </p>

                    </div>

                    <div class="priority-guide-item">

                        <span class="priority-label urgent">
                            Urgent
                        </span>

                        <p>
                            Critical issues requiring immediate
                            attention, including serious safety concerns.
                        </p>

                    </div>

                </section>

                <!-- INFORMATION -->

                <section class="notice-panel">

                    <i class="bi bi-info-circle"></i>

                    <h5>What happens next?</h5>

                    <p>
                        Your submitted report will be available
                        for administrator review. You can monitor
                        its status and administrator remarks through
                        your Maintenance Reports page.
                    </p>

                    <p class="mt-3">
                        For immediate safety hazards, follow your
                        outlet's emergency procedures rather than
                        waiting for an online report to be reviewed.
                    </p>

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

<!-- INTERACTIVE FORM FEATURES -->

<script>

    const prioritySelect = document.getElementById('priority');
    const priorityPreview = document.getElementById('priorityPreview');
    const priorityTitle = document.getElementById('priorityTitle');
    const priorityDescription = document.getElementById('priorityDescription');

    const priorityInformation = {

        low: {
            title: 'Low Priority',
            description: 'Minor issue with limited impact on outlet operations.'
        },

        medium: {
            title: 'Medium Priority',
            description: 'Requires maintenance attention, but normal operations can continue.'
        },

        high: {
            title: 'High Priority',
            description: 'Significant issue affecting equipment or daily outlet operations.'
        },

        urgent: {
            title: 'Urgent Priority',
            description: 'Critical issue requiring immediate attention. Follow emergency procedures for safety hazards.'
        }

    };

    function updatePriority() {

        const selected = prioritySelect.value;

        const information = priorityInformation[selected];

        priorityPreview.className = 'priority-preview';

        if (information) {

            priorityPreview.classList.add(selected);

            priorityTitle.textContent = information.title;

            priorityDescription.textContent = information.description;

        } else {

            priorityTitle.textContent = 'Priority guidance';

            priorityDescription.textContent =
                'Select the appropriate priority level.';

        }

    }

    prioritySelect.addEventListener('change', updatePriority);

    updatePriority();

    /* PHOTO PREVIEW */

    const imageInput = document.getElementById('image');
    const imagePreview = document.getElementById('imagePreview');
    const previewPhoto = document.getElementById('previewPhoto');
    const imageName = document.getElementById('imageName');
    const imageError = document.getElementById('imageError');
    const removeImage = document.getElementById('removeImage');

    let previewUrl = null;

    function clearPreview() {

        if (previewUrl) {

            URL.revokeObjectURL(previewUrl);

            previewUrl = null;

        }

        previewPhoto.removeAttribute('src');

        imagePreview.hidden = true;

        imageName.textContent = '';

    }

    function showImageError(message) {

        imageError.textContent = message;

        imageError.hidden = false;

    }

    imageInput.addEventListener('change', function () {

        clearPreview();

        imageError.hidden = true;

        const file = this.files[0];

        if (!file) {

            return;

        }

        if (file.type && !file.type.startsWith('image/')) {

            this.value = '';

            showImageError('Please select a valid image file.');

            return;

        }

        if (file.size > 5 * 1024 * 1024) {

            this.value = '';

            showImageError('The selected image exceeds the 5 MB file size limit.');

            return;

        }

        previewUrl = URL.createObjectURL(file);

        previewPhoto.src = previewUrl;

        imageName.textContent =
            file.name + ' (' +
            (file.size / 1024 / 1024).toFixed(2) +
            ' MB)';

        imagePreview.hidden = false;

    });

    previewPhoto.addEventListener('error', function () {

        clearPreview();

        showImageError(
            'This image cannot be previewed in your browser. You may select another image.'
        );

    });

    removeImage.addEventListener('click', function () {

        imageInput.value = '';

        clearPreview();

        imageError.hidden = true;

    });

    window.addEventListener('pagehide', function () {

        if (previewUrl) {

            URL.revokeObjectURL(previewUrl);

        }

    });

</script>

</body>
</html>
