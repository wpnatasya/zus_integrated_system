<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Challenge | ZUS Coffee</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #F8F7F2;
            font-family: Arial, sans-serif;
            color: #00205B;
        }

        .topbar {
            background: #00205B;
            color: white;
            padding: 18px 30px;
        }

        .main-content {
            padding: 35px;
            max-width: 1050px;
            margin: auto;
        }

        .page-card {
            background: white;
            border: none;
            border-radius: 14px;
            box-shadow: 0 4px 18px rgba(0, 32, 91, 0.06);
        }

        .btn-primary {
            background: #00205B;
            border-color: #00205B;
        }

        .btn-primary:hover {
            background: #00205B;
            border-color: #00205B;
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/zus-theme.css') }}">
</head>

<body>

    <nav class="topbar d-flex justify-content-between align-items-center">
        <a href="{{ url('/admin/dashboard') }}"
           class="text-white text-decoration-none fw-bold fs-5">
            ZUS COFFEE | ADMIN
        </a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn btn-outline-light btn-sm">
                <i class="bi bi-box-arrow-right me-1"></i> Logout
            </button>
        </form>
    </nav>

    <main class="main-content">

        <a href="{{ route('admin.challenges.index') }}"
           class="text-decoration-none text-muted">
            <i class="bi bi-arrow-left me-1"></i> Back to Challenges
        </a>

        <h2 class="fw-bold mt-3 mb-1">Add New Challenge</h2>
        <p class="text-muted mb-4">
            Create a new gamification challenge for ZUS Coffee customers.
        </p>

        @if($errors->any())
            <div class="alert alert-danger">
                Please check the highlighted information and try again.
            </div>
        @endif

        <div class="page-card p-4">

            <form action="{{ route('admin.challenges.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Challenge Title</label>
                    <input type="text"
                           name="title"
                           class="form-control"
                           value="{{ old('title') }}"
                           placeholder="Example: Complete 5 Purchases"
                           required>
                    @error('title')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Description</label>
                    <textarea name="description"
                              class="form-control"
                              rows="4"
                              placeholder="Describe what customers need to do..."
                              required>{{ old('description') }}</textarea>
                    @error('description')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Challenge Type</label>
                        <select name="challenge_type" class="form-select" required>
                            <option value="">Select challenge type</option>
                            <option value="purchase" {{ old('challenge_type') == 'purchase' ? 'selected' : '' }}>Purchase</option>
                            <option value="visit" {{ old('challenge_type') == 'visit' ? 'selected' : '' }}>Visit</option>
                            <option value="points" {{ old('challenge_type') == 'points' ? 'selected' : '' }}>Points</option>
                            <option value="custom" {{ old('challenge_type') == 'custom' ? 'selected' : '' }}>Custom</option>
                        </select>
                        @error('challenge_type')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Target Value</label>
                        <input type="number"
                               name="target_value"
                               class="form-control"
                               min="1"
                               value="{{ old('target_value', 1) }}"
                               required>
                        @error('target_value')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Points Reward</label>
                        <input type="number"
                               name="points_reward"
                               class="form-control"
                               min="0"
                               value="{{ old('points_reward', 0) }}"
                               required>
                        @error('points_reward')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Status</label>
                        <select name="is_active" class="form-select" required>
                            <option value="1" {{ old('is_active', '1') == '1' ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Start Date</label>
                        <input type="date"
                               name="start_date"
                               class="form-control"
                               value="{{ old('start_date') }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">End Date</label>
                        <input type="date"
                               name="end_date"
                               class="form-control"
                               value="{{ old('end_date') }}">
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ url('/admin/challenges.index') }}"
                       class="btn btn-light border">
                        Cancel
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-2"></i> Save Challenge
                    </button>
                </div>

            </form>
        </div>
    </main>

</body>
</html>
