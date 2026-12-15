<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Reward | ZUS Coffee</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body { background: #F8F7F2; font-family: Arial, sans-serif; }
        .topbar { background: #00205B; padding: 18px 35px; }
        .main-content { padding: 35px; }
        .page-title { color: #00205B; font-weight: 700; }
        .form-card {
            background: white; border-radius: 14px; padding: 30px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.05); max-width: 850px;
        }
        .btn-primary { background: #00205B; border-color: #00205B; }
        .btn-primary:hover { background: #001638; border-color: #001638; }
        .form-label { color: #00205B; font-weight: 600; }
        .form-control, .form-select { padding: 11px; border-radius: 8px; }
    </style>
    <link rel="stylesheet" href="{{ asset('css/zus-theme.css') }}">
</head>

<body>

<nav class="topbar d-flex justify-content-between align-items-center">
    <a href="{{ url('/admin/dashboard') }}" class="text-white text-decoration-none fw-bold fs-5">
        ZUS COFFEE | ADMIN
    </a>

    <a href="{{ route('admin.rewards.index') }}" class="btn btn-outline-light btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Back to Rewards
    </a>
</nav>

<div class="main-content">
    <div class="mb-4">
        <h2 class="page-title mb-1">Edit Reward</h2>
        <p class="text-muted mb-0">Update the selected reward information.</p>
    </div>

    <div class="form-card">

        @if($errors->any())
            <div class="alert alert-danger">
                <strong>Please correct the following errors:</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.rewards.update', $reward->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Reward Name</label>
                <input type="text" name="reward_name" class="form-control"
                       value="{{ old('reward_name', $reward->reward_name) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="4">{{ old('description', $reward->description) }}</textarea>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Points Required</label>
                    <input type="number" name="points_required" class="form-control"
                           value="{{ old('points_required', $reward->points_required) }}"
                           min="1" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Available Stock</label>
                    <input type="number" name="stock" class="form-control"
                           value="{{ old('stock', $reward->stock) }}"
                           min="0" required>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Reward Status</label>
                <select name="is_active" class="form-select" required>
                    <option value="1" {{ old('is_active', (string) $reward->is_active) == '1' ? 'selected' : '' }}>
                        Active
                    </option>
                    <option value="0" {{ old('is_active', (string) $reward->is_active) == '0' ? 'selected' : '' }}>
                        Inactive
                    </option>
                </select>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-check-lg me-1"></i> Update Reward
                </button>

                <a href="{{ route('admin.rewards.index') }}" class="btn btn-light border px-4">
                    Cancel
                </a>
            </div>
        </form>

    </div>
</div>

</body>
</html>
